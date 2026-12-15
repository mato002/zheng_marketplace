<?php

namespace App\Support;

use App\Models\BuyRequest;
use App\Models\Category;
use App\Models\Country;
use App\Models\Lead;
use App\Models\Order;
use App\Models\Page;
use App\Models\Review;
use App\Models\Service;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class AdminTable
{
    public const PER_PAGE_OPTIONS = [10, 15, 25, 50, 100];

    public static function query(string $resource, Request $request): Builder
    {
        $config = self::config($resource);
        $query = $config['model']::query()->with($config['with'] ?? []);

        foreach ($config['where'] ?? [] as $column => $value) {
            $query->where($column, $value);
        }

        if ($search = trim((string) $request->query('q'))) {
            $query->where(function (Builder $builder) use ($config, $search) {
                foreach ($config['search'] as $column) {
                    if (str_contains($column, '.')) {
                        [$relation, $relatedColumn] = explode('.', $column, 2);
                        $builder->orWhereHas(
                            $relation,
                            fn (Builder $related) => $related->where($relatedColumn, 'like', "%{$search}%")
                        );
                    } else {
                        $builder->orWhere($column, 'like', "%{$search}%");
                    }
                }
            });
        }

        foreach (array_keys($config['filters'] ?? []) as $column) {
            if ($request->filled($column)) {
                $query->where($column, $request->query($column));
            }
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date('date_to'));
        }

        return $query;
    }

    public static function perPage(Request $request): int
    {
        $perPage = $request->integer('per_page', 15);

        return in_array($perPage, self::PER_PAGE_OPTIONS, true) ? $perPage : 15;
    }

    public static function filters(string $resource): array
    {
        return self::config($resource)['filters'] ?? [];
    }

    public static function label(string $resource): string
    {
        return self::config($resource)['label'];
    }

    public static function columns(string $resource): array
    {
        return self::config($resource)['columns'];
    }

    public static function value(object $row, string|callable $resolver): mixed
    {
        $value = is_callable($resolver) ? $resolver($row) : data_get($row, $resolver);

        if (is_bool($value)) {
            return $value ? 'Yes' : 'No';
        }

        return $value ?? '';
    }

    public static function resources(): array
    {
        return array_keys(self::configs());
    }

    private static function config(string $resource): array
    {
        return self::configs()[$resource]
            ?? abort(404, 'Unknown export resource.');
    }

    private static function configs(): array
    {
        $activeOptions = ['1' => 'Active', '0' => 'Hidden'];
        $categoryOptions = Category::orderBy('name')->pluck('name', 'id')->all();
        $countryOptions = Country::orderBy('name')->pluck('name', 'id')->all();

        return [
            'services' => [
                'label' => 'Services',
                'model' => Service::class,
                'with' => ['category', 'country'],
                'search' => ['title', 'domain', 'description', 'delivery_time', 'category.name', 'country.name'],
                'filters' => [
                    'status' => ['label' => 'Status', 'options' => ['active' => 'Active', 'draft' => 'Draft', 'archived' => 'Archived']],
                    'category_id' => ['label' => 'Category', 'options' => $categoryOptions, 'quick_create' => 'category'],
                    'country_id' => ['label' => 'Country', 'options' => $countryOptions, 'quick_create' => 'country'],
                    'price_type' => ['label' => 'Price', 'options' => ['fixed' => 'Fixed', 'contact' => 'Contact']],
                    'is_featured' => ['label' => 'Featured', 'options' => ['1' => 'Yes', '0' => 'No']],
                ],
                'columns' => [
                    'Title' => 'title',
                    'Category' => 'category.name',
                    'Country' => fn (Service $row) => $row->country?->name ?? 'Global',
                    'Price' => fn (Service $row) => $row->price_type === 'fixed' ? '$'.number_format((float) $row->price, 2) : 'Contact',
                    'Delivery' => 'delivery_time',
                    'Status' => 'status',
                    'Created' => fn (Service $row) => $row->created_at->format('Y-m-d H:i'),
                ],
            ],
            'categories' => [
                'label' => 'Categories',
                'model' => Category::class,
                'search' => ['name', 'slug', 'description'],
                'filters' => ['is_active' => ['label' => 'Visibility', 'options' => $activeOptions]],
                'columns' => [
                    'Name' => 'name',
                    'Slug' => 'slug',
                    'Active' => 'is_active',
                    'Created' => fn (Category $row) => $row->created_at->format('Y-m-d H:i'),
                ],
            ],
            'countries' => [
                'label' => 'Countries',
                'model' => Country::class,
                'search' => ['name', 'iso_code'],
                'filters' => ['is_active' => ['label' => 'Visibility', 'options' => $activeOptions]],
                'columns' => [
                    'Name' => 'name',
                    'ISO Code' => 'iso_code',
                    'Active' => 'is_active',
                    'Created' => fn (Country $row) => $row->created_at->format('Y-m-d H:i'),
                ],
            ],
            'buy-requests' => [
                'label' => 'Buy Requests',
                'model' => BuyRequest::class,
                'with' => ['category', 'country'],
                'search' => ['title', 'budget', 'quantity', 'description', 'category.name', 'country.name'],
                'filters' => [
                    'status' => ['label' => 'Status', 'options' => ['active' => 'Active', 'fulfilled' => 'Fulfilled', 'archived' => 'Archived']],
                    'category_id' => ['label' => 'Category', 'options' => $categoryOptions, 'quick_create' => 'category'],
                    'country_id' => ['label' => 'Country', 'options' => $countryOptions, 'quick_create' => 'country'],
                ],
                'columns' => [
                    'Title' => 'title',
                    'Category' => 'category.name',
                    'Country' => fn (BuyRequest $row) => $row->country?->name ?? 'Global',
                    'Budget' => 'budget',
                    'Quantity' => 'quantity',
                    'Status' => 'status',
                    'Created' => fn (BuyRequest $row) => $row->created_at->format('Y-m-d H:i'),
                ],
            ],
            'reviews' => [
                'label' => 'Reviews',
                'model' => Review::class,
                'with' => ['service'],
                'search' => ['name', 'comment', 'service.title'],
                'filters' => [
                    'is_approved' => ['label' => 'Approval', 'options' => ['1' => 'Approved', '0' => 'Pending']],
                    'rating' => ['label' => 'Rating', 'options' => ['5' => '5 stars', '4' => '4 stars', '3' => '3 stars', '2' => '2 stars', '1' => '1 star']],
                ],
                'columns' => [
                    'Reviewer' => 'name',
                    'Service' => 'service.title',
                    'Rating' => 'rating',
                    'Comment' => 'comment',
                    'Approved' => 'is_approved',
                    'Created' => fn (Review $row) => $row->created_at->format('Y-m-d H:i'),
                ],
            ],
            'users' => [
                'label' => 'Users',
                'model' => User::class,
                'search' => ['name', 'email'],
                'filters' => [
                    'role' => ['label' => 'Role', 'options' => ['admin' => 'Admin', 'seller' => 'Seller', 'user' => 'User']],
                    'status' => ['label' => 'Status', 'options' => ['active' => 'Active', 'suspended' => 'Suspended', 'banned' => 'Banned']],
                ],
                'columns' => [
                    'Name' => 'name',
                    'Email' => 'email',
                    'Role' => 'role',
                    'Status' => 'status',
                    'Verified' => fn (User $row) => $row->email_verified_at?->format('Y-m-d H:i') ?? 'No',
                    'Created' => fn (User $row) => $row->created_at->format('Y-m-d H:i'),
                ],
            ],
            'pages' => [
                'label' => 'Pages',
                'model' => Page::class,
                'search' => ['title', 'slug', 'content'],
                'filters' => ['is_active' => ['label' => 'Visibility', 'options' => ['1' => 'Published', '0' => 'Hidden']]],
                'columns' => [
                    'Title' => 'title',
                    'Slug' => 'slug',
                    'Published' => 'is_active',
                    'Updated' => fn (Page $row) => $row->updated_at->format('Y-m-d H:i'),
                ],
            ],
            'orders' => [
                'label' => 'Orders',
                'model' => Order::class,
                'with' => ['buyer', 'seller', 'service', 'buyRequest'],
                'search' => ['order_number', 'guest_name', 'guest_email', 'tx_hash', 'buyer.name', 'buyer.email', 'service.title'],
                'filters' => [
                    'status' => ['label' => 'Order status', 'options' => ['pending' => 'Pending', 'paid' => 'Paid', 'completed' => 'Completed', 'cancelled' => 'Cancelled', 'disputed' => 'Disputed']],
                    'payment_status' => ['label' => 'Payment', 'options' => ['awaiting_payment' => 'Awaiting payment', 'submitted' => 'Submitted', 'confirmed' => 'Confirmed', 'rejected' => 'Rejected']],
                    'payment_method' => ['label' => 'Method', 'options' => ['usdt' => 'USDT', 'paystack' => 'Paystack']],
                ],
                'columns' => [
                    'Order' => 'order_number',
                    'Customer' => fn (Order $row) => $row->customerName(),
                    'Email' => fn (Order $row) => $row->customerEmail(),
                    'Amount' => fn (Order $row) => '$'.number_format((float) $row->amount, 2),
                    'Payment' => 'payment_status',
                    'Status' => 'status',
                    'Created' => fn (Order $row) => $row->created_at->format('Y-m-d H:i'),
                ],
            ],
            'tickets' => [
                'label' => 'Tickets',
                'model' => Ticket::class,
                'with' => ['user', 'order'],
                'search' => ['subject', 'user.name', 'user.email', 'order.order_number'],
                'filters' => [
                    'status' => ['label' => 'Status', 'options' => ['open' => 'Open', 'in_progress' => 'In progress', 'resolved' => 'Resolved', 'closed' => 'Closed']],
                    'priority' => ['label' => 'Priority', 'options' => ['low' => 'Low', 'normal' => 'Normal', 'high' => 'High']],
                ],
                'columns' => [
                    'Subject' => 'subject',
                    'User' => 'user.name',
                    'Email' => 'user.email',
                    'Order' => 'order.order_number',
                    'Priority' => 'priority',
                    'Status' => 'status',
                    'Created' => fn (Ticket $row) => $row->created_at->format('Y-m-d H:i'),
                ],
            ],
            'leads' => [
                'label' => 'Leads',
                'model' => Lead::class,
                'with' => ['service', 'buyRequest', 'country'],
                'search' => ['customer_name', 'email', 'contact_handle', 'message', 'service.title', 'buyRequest.title'],
                'filters' => [
                    'status' => ['label' => 'Status', 'options' => ['new' => 'New', 'contacted' => 'Contacted', 'negotiating' => 'Negotiating', 'completed' => 'Completed', 'closed' => 'Closed', 'spam' => 'Spam']],
                    'inquiry_type' => ['label' => 'Type', 'options' => ['buy' => 'Buying', 'sell' => 'Selling', 'question' => 'Question']],
                    'country_id' => ['label' => 'Country', 'options' => $countryOptions, 'quick_create' => 'country'],
                ],
                'columns' => [
                    'Name' => 'customer_name',
                    'Email' => 'email',
                    'Platform' => 'preferred_platform',
                    'Contact' => 'contact_handle',
                    'Country' => 'country.name',
                    'Status' => 'status',
                    'Created' => fn (Lead $row) => $row->created_at->format('Y-m-d H:i'),
                ],
            ],
            'moderation-services' => [
                'label' => 'Pending Services',
                'model' => Service::class,
                'with' => ['category', 'country'],
                'where' => ['status' => 'draft'],
                'search' => ['title', 'description', 'category.name', 'country.name'],
                'filters' => [
                    'category_id' => ['label' => 'Category', 'options' => $categoryOptions, 'quick_create' => 'category'],
                    'country_id' => ['label' => 'Country', 'options' => $countryOptions, 'quick_create' => 'country'],
                ],
                'columns' => [
                    'Title' => 'title',
                    'Category' => 'category.name',
                    'Country' => fn (Service $row) => $row->country?->name ?? 'Global',
                    'Price' => fn (Service $row) => $row->price_type === 'fixed' ? '$'.number_format((float) $row->price, 2) : 'Contact',
                    'Submitted' => fn (Service $row) => $row->created_at->format('Y-m-d H:i'),
                ],
            ],
            'moderation-requests' => [
                'label' => 'Pending Buy Requests',
                'model' => BuyRequest::class,
                'with' => ['category', 'country'],
                'where' => ['status' => 'pending'],
                'search' => ['title', 'description', 'budget', 'category.name', 'country.name'],
                'filters' => [
                    'category_id' => ['label' => 'Category', 'options' => $categoryOptions, 'quick_create' => 'category'],
                    'country_id' => ['label' => 'Country', 'options' => $countryOptions, 'quick_create' => 'country'],
                ],
                'columns' => [
                    'Title' => 'title',
                    'Category' => 'category.name',
                    'Country' => fn (BuyRequest $row) => $row->country?->name ?? 'Global',
                    'Budget' => 'budget',
                    'Quantity' => 'quantity',
                    'Submitted' => fn (BuyRequest $row) => $row->created_at->format('Y-m-d H:i'),
                ],
            ],
        ];
    }
}
