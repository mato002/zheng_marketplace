<?php

namespace App\Support;

use App\Models\BuyRequest;
use App\Models\Category;
use App\Models\Country;
use App\Models\HeroSlide;
use App\Models\Lead;
use App\Models\Order;
use App\Models\Page;
use App\Models\Review;
use App\Models\Service;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class AdminBulkActions
{
    /**
     * @return array<string, string>
     */
    public static function actionLabels(string $resource): array
    {
        return match ($resource) {
            'services', 'buy-requests' => [
                'publish' => 'Publish on website',
                'hide' => 'Hide from website',
                'delete' => 'Delete permanently',
            ],
            'categories', 'countries', 'pages', 'hero-slides' => [
                'publish' => 'Publish on website',
                'hide' => 'Hide from website',
                'delete' => 'Delete permanently',
            ],
            'reviews' => [
                'publish' => 'Show on website',
                'hide' => 'Hide from website',
                'delete' => 'Delete permanently',
            ],
            'users' => [
                'activate' => 'Set active',
                'suspend' => 'Suspend accounts',
                'ban' => 'Ban accounts',
                'delete' => 'Delete permanently',
            ],
            'orders' => [
                'complete' => 'Mark completed',
                'cancel' => 'Mark cancelled',
            ],
            'tickets' => [
                'resolve' => 'Mark resolved',
                'close' => 'Close tickets',
            ],
            'leads' => [
                'contacted' => 'Mark contacted',
                'spam' => 'Mark as spam',
                'close' => 'Close leads',
                'delete' => 'Delete permanently',
            ],
            'moderation-services' => [
                'publish' => 'Approve & publish',
                'hide' => 'Reject (archive)',
            ],
            'moderation-requests' => [
                'publish' => 'Approve & publish',
                'hide' => 'Reject (archive)',
            ],
            default => [],
        };
    }

    public static function supports(string $resource): bool
    {
        return self::actionLabels($resource) !== [];
    }

    public static function isDestructive(string $action): bool
    {
        return in_array($action, ['delete', 'ban', 'cancel'], true);
    }

    /**
     * @param  list<int>  $ids
     * @return array{updated: int, skipped: int, message: string}
     */
    public static function run(string $resource, string $action, array $ids, ?User $actor = null): array
    {
        $labels = self::actionLabels($resource);

        if (! array_key_exists($action, $labels)) {
            abort(422, 'Unknown bulk action.');
        }

        $models = self::modelsFor($resource, $ids);

        if ($models->isEmpty()) {
            return [
                'updated' => 0,
                'skipped' => count($ids),
                'message' => 'No matching records were found for the selected items.',
            ];
        }

        return match ($resource) {
            'services' => self::runServices($action, $models),
            'buy-requests' => self::runBuyRequests($action, $models),
            'categories' => self::runCategories($action, $models),
            'countries' => self::runCountries($action, $models),
            'pages' => self::runPages($action, $models),
            'hero-slides' => self::runHeroSlides($action, $models),
            'reviews' => self::runReviews($action, $models),
            'users' => self::runUsers($action, $models, $actor),
            'orders' => self::runOrders($action, $models),
            'tickets' => self::runTickets($action, $models),
            'leads' => self::runLeads($action, $models),
            'moderation-services', 'moderation-requests' => self::runStatusVisibility($action, $models),
            default => abort(404),
        };
    }

    /**
     * @param  list<int>  $ids
     * @return Collection<int, Model>
     */
    private static function modelsFor(string $resource, array $ids): Collection
    {
        $class = self::modelClass($resource);
        $query = $class::query()->whereIn('id', $ids);

        if ($resource === 'moderation-services') {
            $query->where('status', 'draft');
        }

        if ($resource === 'moderation-requests') {
            $query->where('status', 'pending');
        }

        if ($resource === 'services') {
            $query->with('galleryImages');
        }

        return $query->get();
    }

    private static function modelClass(string $resource): string
    {
        return match ($resource) {
            'hero-slides' => HeroSlide::class,
            'moderation-services', 'services' => Service::class,
            'moderation-requests', 'buy-requests' => BuyRequest::class,
            'categories' => Category::class,
            'countries' => Country::class,
            'pages' => Page::class,
            'reviews' => Review::class,
            'users' => User::class,
            'orders' => Order::class,
            'tickets' => Ticket::class,
            'leads' => Lead::class,
            default => abort(404, 'Unknown bulk resource.'),
        };
    }

    /**
     * @param  Collection<int, Service>  $models
     */
    private static function runServices(string $action, Collection $models): array
    {
        if ($action === 'delete') {
            return self::deleteModels($models, function (Service $service) {
                StoredUpload::delete($service->featured_image);
                StoredUpload::delete($service->document_path, 'local');
                foreach ($service->galleryImages as $galleryImage) {
                    StoredUpload::delete($galleryImage->image_path);
                }
                $service->delete();
            });
        }

        return self::runStatusVisibility($action, $models);
    }

    /**
     * @param  Collection<int, BuyRequest>  $models
     */
    private static function runBuyRequests(string $action, Collection $models): array
    {
        if ($action === 'delete') {
            return self::deleteModels($models, function (BuyRequest $buyRequest) {
                StoredUpload::delete($buyRequest->featured_image);
                $buyRequest->delete();
            });
        }

        $updated = 0;
        $skipped = 0;

        foreach ($models as $model) {
            if ($model->status === 'fulfilled') {
                $skipped++;

                continue;
            }

            $model->update([
                'status' => $action === 'publish' ? 'active' : 'archived',
            ]);
            $updated++;
        }

        return self::result($updated, $skipped, $action);
    }

    /**
     * @param  Collection<int, Category>  $models
     */
    private static function runCategories(string $action, Collection $models): array
    {
        if ($action === 'delete') {
            return self::deleteModels($models, function (Category $category) {
                StoredUpload::delete($category->image);
                $category->delete();
            });
        }

        return self::runBooleanField($action, $models, 'is_active');
    }

    /**
     * @param  Collection<int, Country>  $models
     */
    private static function runCountries(string $action, Collection $models): array
    {
        if ($action === 'delete') {
            return self::deleteModels($models, function (Country $country) {
                StoredUpload::delete($country->flag);
                $country->delete();
            });
        }

        return self::runBooleanField($action, $models, 'is_active');
    }

    /**
     * @param  Collection<int, Page>  $models
     */
    private static function runPages(string $action, Collection $models): array
    {
        if ($action === 'delete') {
            return self::deleteModels($models, fn (Page $page) => $page->delete());
        }

        return self::runBooleanField($action, $models, 'is_active');
    }

    /**
     * @param  Collection<int, HeroSlide>  $models
     */
    private static function runHeroSlides(string $action, Collection $models): array
    {
        if ($action === 'delete') {
            return self::deleteModels($models, function (HeroSlide $slide) {
                StoredUpload::delete($slide->image_path);
                $slide->delete();
            });
        }

        return self::runBooleanField($action, $models, 'is_active');
    }

    /**
     * @param  Collection<int, Review>  $models
     */
    private static function runReviews(string $action, Collection $models): array
    {
        if ($action === 'delete') {
            return self::deleteModels($models, fn (Review $review) => $review->delete());
        }

        return self::runBooleanField($action, $models, 'is_approved');
    }

    /**
     * @param  Collection<int, Model>  $models
     */
    private static function runBooleanField(string $action, Collection $models, string $column): array
    {
        $value = $action === 'publish';
        $updated = 0;

        foreach ($models as $model) {
            $model->update([$column => $value]);
            $updated++;
        }

        return self::result($updated, 0, $action);
    }

    /**
     * @param  Collection<int, Model>  $models
     */
    private static function runStatusVisibility(string $action, Collection $models): array
    {
        $updated = 0;

        foreach ($models as $model) {
            $model->update([
                'status' => $action === 'publish' ? 'active' : 'archived',
            ]);
            $updated++;
        }

        return self::result($updated, 0, $action);
    }

    /**
     * @param  Collection<int, User>  $models
     */
    private static function runUsers(string $action, Collection $models, ?User $actor): array
    {
        $updated = 0;
        $skipped = 0;

        foreach ($models as $user) {
            if ($actor && $actor->id === $user->id) {
                $skipped++;

                continue;
            }

            if ($action === 'delete') {
                if ($user->isAdmin() && User::query()->where('role', 'admin')->count() <= 1) {
                    $skipped++;

                    continue;
                }

                if ($user->orders()->exists() || $user->sellerServices()->exists()) {
                    $skipped++;

                    continue;
                }

                StoredUpload::delete($user->avatar);
                $user->delete();
                $updated++;

                continue;
            }

            $user->update([
                'status' => match ($action) {
                    'activate' => 'active',
                    'suspend' => 'suspended',
                    'ban' => 'banned',
                    default => $user->status,
                },
                'suspended_until' => $action === 'suspend' ? now()->addDays(7) : null,
            ]);
            $updated++;
        }

        return self::result($updated, $skipped, $action);
    }

    /**
     * @param  Collection<int, Order>  $models
     */
    private static function runOrders(string $action, Collection $models): array
    {
        $updated = 0;

        foreach ($models as $order) {
            $order->update([
                'status' => $action === 'complete' ? 'completed' : 'cancelled',
            ]);
            $updated++;
        }

        return self::result($updated, 0, $action);
    }

    /**
     * @param  Collection<int, Ticket>  $models
     */
    private static function runTickets(string $action, Collection $models): array
    {
        $updated = 0;

        foreach ($models as $ticket) {
            $ticket->update([
                'status' => $action === 'resolve' ? 'resolved' : 'closed',
            ]);
            $updated++;
        }

        return self::result($updated, 0, $action);
    }

    /**
     * @param  Collection<int, Lead>  $models
     */
    private static function runLeads(string $action, Collection $models): array
    {
        if ($action === 'delete') {
            return self::deleteModels($models, fn (Lead $lead) => $lead->delete());
        }

        $updated = 0;

        foreach ($models as $lead) {
            $lead->update([
                'status' => match ($action) {
                    'contacted' => 'contacted',
                    'spam' => 'spam',
                    default => 'closed',
                },
            ]);
            $updated++;
        }

        return self::result($updated, 0, $action);
    }

    /**
     * @param  Collection<int, Model>  $models
     */
    private static function deleteModels(Collection $models, callable $deleter): array
    {
        $updated = 0;
        $skipped = 0;

        foreach ($models as $model) {
            try {
                $deleter($model);
                $updated++;
            } catch (\Throwable) {
                $skipped++;
            }
        }

        return self::result($updated, $skipped, 'delete');
    }

    /**
     * @return array{updated: int, skipped: int, message: string}
     */
    private static function result(int $updated, int $skipped, string $action): array
    {
        $actionLabel = match ($action) {
            'publish' => 'published on the website',
            'hide' => 'hidden from the website',
            'delete' => 'deleted',
            'activate' => 'set to active',
            'suspend' => 'suspended',
            'ban' => 'banned',
            'complete' => 'marked completed',
            'cancel' => 'marked cancelled',
            'resolve' => 'marked resolved',
            'close' => 'closed',
            'contacted' => 'marked contacted',
            'spam' => 'marked as spam',
            default => 'updated',
        };

        $message = "{$updated} record(s) {$actionLabel}.";

        if ($skipped > 0) {
            $message .= " {$skipped} item(s) were skipped.";
        }

        return compact('updated', 'skipped', 'message');
    }
}
