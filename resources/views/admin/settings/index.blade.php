<x-app-layout>
    <x-slot name="header">
        <h2 class="font-heading font-semibold text-2xl text-primary-text leading-tight">
            {{ __('Global Settings') }}
        </h2>
    </x-slot>

    @if(session('success'))
        <div class="mb-6 bg-success/10 border border-success/20 text-success px-4 py-3 rounded-lg" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="max-w-4xl" x-data="{ workspace: 'general' }">
        <div class="border-b border-border mb-6 overflow-x-auto">
            <nav class="-mb-px flex space-x-6 sm:space-x-8 min-w-max" aria-label="Settings workspaces">
                <button type="button" @click="workspace = 'general'"
                        :class="workspace === 'general' ? 'border-primary text-primary' : 'border-transparent text-secondary-text hover:text-primary-text hover:border-gray-300'"
                        class="whitespace-nowrap py-3 px-1 border-b-2 font-medium text-sm transition">
                    General & SEO
                </button>
                <button type="button" @click="workspace = 'contact'"
                        :class="workspace === 'contact' ? 'border-primary text-primary' : 'border-transparent text-secondary-text hover:text-primary-text hover:border-gray-300'"
                        class="whitespace-nowrap py-3 px-1 border-b-2 font-medium text-sm transition">
                    Contact
                </button>
                <button type="button" @click="workspace = 'telegram'"
                        :class="workspace === 'telegram' ? 'border-primary text-primary' : 'border-transparent text-secondary-text hover:text-primary-text hover:border-gray-300'"
                        class="whitespace-nowrap py-3 px-1 border-b-2 font-medium text-sm transition">
                    Telegram Alerts
                </button>
                <button type="button" @click="workspace = 'usdt'"
                        :class="workspace === 'usdt' ? 'border-primary text-primary' : 'border-transparent text-secondary-text hover:text-primary-text hover:border-gray-300'"
                        class="whitespace-nowrap py-3 px-1 border-b-2 font-medium text-sm transition">
                    USDT Wallets
                </button>
                <button type="button" @click="workspace = 'payments'"
                        :class="workspace === 'payments' ? 'border-primary text-primary' : 'border-transparent text-secondary-text hover:text-primary-text hover:border-gray-300'"
                        class="whitespace-nowrap py-3 px-1 border-b-2 font-medium text-sm transition">Payments</button>
                <button type="button" @click="workspace = 'blockchain'"
                        :class="workspace === 'blockchain' ? 'border-primary text-primary' : 'border-transparent text-secondary-text hover:text-primary-text hover:border-gray-300'"
                        class="whitespace-nowrap py-3 px-1 border-b-2 font-medium text-sm transition">
                    Blockchain APIs
                </button>
                <button type="button" @click="workspace = 'footer'"
                        :class="workspace === 'footer' ? 'border-primary text-primary' : 'border-transparent text-secondary-text hover:text-primary-text hover:border-gray-300'"
                        class="whitespace-nowrap py-3 px-1 border-b-2 font-medium text-sm transition">
                    Footer
                </button>
            </nav>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-border overflow-hidden">
            <form action="{{ route('admin.settings.store') }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8">
                @csrf

                {{-- General & SEO --}}
                <div x-show="workspace === 'general'" x-cloak>
                    <h3 class="text-lg font-heading font-bold text-dark mb-1">General & SEO Settings</h3>
                    <p class="text-sm text-secondary-text mb-6">Site name, branding assets, and search engine metadata.</p>

                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label for="site_name" class="block text-sm font-medium text-primary-text mb-2">Site Name</label>
                            <input type="text" name="site_name" id="site_name" value="{{ old('site_name', $settings['site_name']) }}" class="w-full rounded-lg border-border focus:ring-primary focus:border-primary shadow-sm bg-gray-50 text-sm">
                            <x-input-error :messages="$errors->get('site_name')" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label for="site_logo" class="block text-sm font-medium text-primary-text mb-2">Site Logo</label>
                                <p class="text-xs text-secondary-text mb-3">Shown in the header, footer, and login page. PNG or WebP recommended. Max 2MB.</p>

                                @if($logoUrl)
                                    <div class="mb-3 flex items-center gap-4 p-3 rounded-lg border border-border bg-secondary-bg/50">
                                        <img src="{{ $logoUrl }}" alt="Current logo" class="h-12 w-auto max-w-[160px] object-contain">
                                        <label class="inline-flex items-center text-xs text-secondary-text cursor-pointer">
                                            <input type="checkbox" name="remove_site_logo" value="1" class="rounded border-border text-danger focus:ring-primary mr-2">
                                            Remove logo
                                        </label>
                                    </div>
                                @elseif($settings['site_logo'])
                                    <div class="mb-3 p-3 rounded-lg border border-danger/20 bg-danger/5 text-xs text-danger">
                                        The saved logo file is missing. Upload it again and verify storage permissions.
                                    </div>
                                @endif

                                <input type="file" name="site_logo" id="site_logo" accept="image/png,image/jpeg,image/jpg,image/gif,image/webp" class="block w-full text-sm text-secondary-text border border-border rounded-lg cursor-pointer bg-gray-50 focus:outline-none">
                                <x-input-error :messages="$errors->get('site_logo')" class="mt-2" />
                            </div>

                            <div>
                                <label for="site_favicon" class="block text-sm font-medium text-primary-text mb-2">Favicon</label>
                                <p class="text-xs text-secondary-text mb-3">Use a square ICO or PNG. For Google, 48×48, 96×96, or 144×144 is recommended. Max 512KB.</p>

                                @if($faviconUrl)
                                    <div class="mb-3 flex items-center gap-4 p-3 rounded-lg border border-border bg-secondary-bg/50">
                                        <img src="{{ $faviconUrl }}" alt="Current favicon" class="h-8 w-8 object-contain">
                                        <label class="inline-flex items-center text-xs text-secondary-text cursor-pointer">
                                            <input type="checkbox" name="remove_site_favicon" value="1" class="rounded border-border text-danger focus:ring-primary mr-2">
                                            Remove favicon
                                        </label>
                                    </div>
                                @elseif($settings['site_favicon'])
                                    <div class="mb-3 p-3 rounded-lg border border-danger/20 bg-danger/5 text-xs text-danger">
                                        The saved favicon file is missing. Upload it again and verify storage permissions.
                                    </div>
                                @endif

                                <input type="file" name="site_favicon" id="site_favicon" accept="image/png,image/x-icon,image/vnd.microsoft.icon,.ico,image/jpeg,image/gif,image/webp" class="block w-full text-sm text-secondary-text border border-border rounded-lg cursor-pointer bg-gray-50 focus:outline-none">
                                <x-input-error :messages="$errors->get('site_favicon')" class="mt-2" />
                            </div>
                        </div>

                        <div>
                            <label for="seo_description" class="block text-sm font-medium text-primary-text mb-2">SEO Meta Description</label>
                            <textarea name="seo_description" id="seo_description" rows="3" class="w-full rounded-lg border-border focus:ring-primary focus:border-primary shadow-sm bg-gray-50 text-sm">{{ old('seo_description', $settings['seo_description']) }}</textarea>
                        </div>

                        <div>
                            <label for="seo_keywords" class="block text-sm font-medium text-primary-text mb-2">SEO Keywords (comma separated)</label>
                            <input type="text" name="seo_keywords" id="seo_keywords" value="{{ old('seo_keywords', $settings['seo_keywords']) }}" class="w-full rounded-lg border-border focus:ring-primary focus:border-primary shadow-sm bg-gray-50 text-sm">
                        </div>

                        <div>
                            <label for="seo_og_image" class="block text-sm font-medium text-primary-text mb-2">Social Share Image</label>
                            <p class="text-xs text-secondary-text mb-3">Shown when your site link is shared on WhatsApp, Telegram, Facebook, X, and LinkedIn. Use 1200×630 px with your logo and tagline for best results.</p>

                            @if($ogImageUrl ?? null)
                                <div class="mb-3 flex items-center gap-4 p-3 rounded-lg border border-border bg-secondary-bg/50">
                                    <img src="{{ $ogImageUrl }}" alt="Current social share image" class="h-20 w-auto max-w-[240px] object-cover rounded-lg border border-border">
                                    <label class="inline-flex items-center text-xs text-secondary-text cursor-pointer">
                                        <input type="checkbox" name="remove_seo_og_image" value="1" class="rounded border-border text-danger focus:ring-primary mr-2">
                                        Remove share image
                                    </label>
                                </div>
                            @elseif($settings['seo_og_image'] ?? null)
                                <div class="mb-3 p-3 rounded-lg border border-danger/20 bg-danger/5 text-xs text-danger">
                                    The saved share image file is missing. Upload it again.
                                </div>
                            @endif

                            <input type="file" name="seo_og_image" id="seo_og_image" accept="image/png,image/jpeg,image/jpg,image/gif,image/webp" class="block w-full text-sm text-secondary-text border border-border rounded-lg cursor-pointer bg-gray-50 focus:outline-none">
                            <p class="text-xs text-secondary-text mt-2">If empty, the site logo or an auto-generated preview card is used.</p>
                            <x-input-error :messages="$errors->get('seo_og_image')" class="mt-2" />
                        </div>
                    </div>
                </div>

                {{-- Contact --}}
                <div
                    x-show="workspace === 'contact'"
                    x-cloak
                    x-data="{
                        channels: @js(array_values($contactChannels)),
                        platforms: @js($contactPlatforms),
                        iconSlugs: @js(\App\Support\ContactChannels::ICON_SLUGS),
                        channelModal: false,
                        editingIndex: null,
                        draft: { platform: 'wechat', label: 'WeChat', value: '', enabled: true },
                        modalError: '',
                        openAddChannel() {
                            this.editingIndex = null;
                            this.draft = { platform: 'wechat', label: 'WeChat', value: '', enabled: true };
                            this.modalError = '';
                            this.channelModal = true;
                        },
                        openEditChannel(index) {
                            this.editingIndex = index;
                            this.draft = { ...this.channels[index] };
                            this.modalError = '';
                            this.channelModal = true;
                        },
                        saveChannel() {
                            this.draft.label = this.draft.label.trim() || this.platforms[this.draft.platform] || 'Contact';
                            this.draft.value = this.draft.value.trim();
                            if (!this.draft.value) {
                                this.modalError = 'Enter a username, ID, number, email, or URL.';
                                return;
                            }
                            if (this.editingIndex === null) {
                                this.channels.push({ ...this.draft });
                            } else {
                                this.channels[this.editingIndex] = { ...this.draft };
                            }
                            this.channelModal = false;
                        },
                        move(index, direction) {
                            const target = index + direction;
                            if (target < 0 || target >= this.channels.length) return;
                            [this.channels[index], this.channels[target]] = [this.channels[target], this.channels[index]];
                        },
                        platformChanged(channel) {
                            channel.label = this.platforms[channel.platform] || 'Contact';
                        }
                    }"
                >
                    <h3 class="text-lg font-heading font-bold text-dark mb-1">Contact Information</h3>
                    <p class="text-sm text-secondary-text mb-6">Add the channels customers should use. Only enabled channels are shown on the storefront.</p>

                    <div class="space-y-5">
                        <div>
                            <label for="contact_email" class="block text-sm font-medium text-primary-text mb-2">Contact Email</label>
                            <input type="email" name="contact_email" id="contact_email" value="{{ old('contact_email', $settings['contact_email']) }}" class="w-full rounded-lg border-border focus:ring-primary focus:border-primary shadow-sm bg-gray-50 text-sm">
                            <p class="text-xs text-secondary-text mt-1.5">Administrative email. Add Email below too if you want it displayed publicly.</p>
                        </div>

                        <div class="flex items-center justify-between gap-3 border-t border-border pt-5">
                            <div>
                                <h4 class="text-sm font-semibold text-primary-text">Public channels</h4>
                                <p class="text-xs text-secondary-text mt-0.5">Use a username, phone number, ID, email, or full URL.</p>
                            </div>
                            <button type="button" @click="openAddChannel()" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-primary text-white text-sm font-medium hover:bg-primary-hover transition whitespace-nowrap">
                                <span class="text-lg leading-none">+</span> Add channel
                            </button>
                        </div>

                        <template x-if="channels.length === 0">
                            <div class="rounded-xl border border-dashed border-border bg-secondary-bg/40 py-8 px-4 text-center">
                                <p class="text-sm text-secondary-text">No public contact channels configured.</p>
                                <button type="button" @click="openAddChannel()" class="mt-2 text-sm font-medium text-primary hover:underline">Add your first channel</button>
                            </div>
                        </template>

                        <div x-show="channels.length > 0" class="rounded-xl border border-border overflow-hidden divide-y divide-border">
                            <template x-for="(channel, index) in channels" :key="index">
                                <div class="flex items-center gap-3 px-3 sm:px-4 py-3 bg-white hover:bg-secondary-bg/40 transition">
                                    <div class="w-9 h-9 rounded-lg bg-primary/10 text-primary flex items-center justify-center font-bold text-sm flex-shrink-0">
                                        <template x-if="iconSlugs[channel.platform]">
                                            <img :src="`https://cdn.simpleicons.org/${iconSlugs[channel.platform]}/f9561f`" alt="" class="w-5 h-5 object-contain">
                                        </template>
                                        <template x-if="!iconSlugs[channel.platform]">
                                            <span x-text="(channel.label || '?').charAt(0).toUpperCase()"></span>
                                        </template>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center gap-2">
                                            <span class="font-medium text-sm text-primary-text truncate" x-text="channel.label"></span>
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-medium" :class="channel.enabled ? 'bg-success/10 text-success' : 'bg-gray-100 text-secondary-text'" x-text="channel.enabled ? 'Shown' : 'Hidden'"></span>
                                        </div>
                                        <p class="text-xs text-secondary-text truncate mt-0.5" x-text="channel.value"></p>
                                    </div>
                                    <div class="flex items-center gap-0.5 flex-shrink-0">
                                        <button type="button" @click="move(index, -1)" :disabled="index === 0" class="p-2 text-secondary-text hover:text-primary disabled:opacity-25" title="Move up">↑</button>
                                        <button type="button" @click="move(index, 1)" :disabled="index === channels.length - 1" class="p-2 text-secondary-text hover:text-primary disabled:opacity-25" title="Move down">↓</button>
                                        <button type="button" @click="openEditChannel(index)" class="p-2 text-primary hover:bg-primary/10 rounded-lg text-xs font-medium" title="Edit">Edit</button>
                                        <button type="button" @click="channels.splice(index, 1)" class="p-2 text-danger hover:bg-danger/10 rounded-lg text-lg leading-none" title="Remove">×</button>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <template x-for="(channel, index) in channels" :key="`input-${index}`">
                            <div class="hidden">
                                <input type="hidden" :name="`contact_channels[${index}][platform]`" :value="channel.platform">
                                <input type="hidden" :name="`contact_channels[${index}][label]`" :value="channel.label">
                                <input type="hidden" :name="`contact_channels[${index}][value]`" :value="channel.value">
                                <input type="hidden" :name="`contact_channels[${index}][enabled]`" :value="channel.enabled ? 1 : 0">
                            </div>
                        </template>

                        <x-input-error :messages="$errors->get('contact_channels')" />
                    </div>

                    {{-- Add / edit channel modal --}}
                    <div x-show="channelModal" x-cloak @keydown.escape.window="channelModal = false" class="fixed inset-0 z-[80] flex items-center justify-center p-4">
                        <div class="absolute inset-0 bg-black/50" @click="channelModal = false"></div>
                        <div x-show="channelModal" x-transition class="relative w-full max-w-lg bg-white rounded-2xl shadow-2xl border border-border overflow-hidden">
                            <div class="flex items-center justify-between px-5 sm:px-6 py-4 border-b border-border">
                                <div>
                                    <h3 class="text-lg font-heading font-bold text-primary-text" x-text="editingIndex === null ? 'Add contact channel' : 'Edit contact channel'"></h3>
                                    <p class="text-xs text-secondary-text mt-0.5">This channel can be shown anywhere customers contact you.</p>
                                </div>
                                <button type="button" @click="channelModal = false" class="p-2 text-secondary-text hover:text-primary-text text-xl leading-none">×</button>
                            </div>

                            <div class="p-5 sm:p-6 space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-primary-text mb-1.5">Platform</label>
                                    <div class="grid grid-cols-3 sm:grid-cols-4 gap-2 max-h-44 overflow-y-auto pr-1">
                                        <template x-for="(name, key) in platforms" :key="key">
                                            <button
                                                type="button"
                                                @click="draft.platform = key; draft.label = name"
                                                class="flex flex-col items-center justify-center gap-1.5 min-h-16 px-2 py-2 rounded-lg border text-xs font-medium transition"
                                                :class="draft.platform === key ? 'border-primary bg-primary/5 text-primary' : 'border-border bg-white text-secondary-text hover:border-primary/40'"
                                            >
                                                <template x-if="iconSlugs[key]">
                                                    <img :src="`https://cdn.simpleicons.org/${iconSlugs[key]}/f9561f`" alt="" class="w-5 h-5 object-contain">
                                                </template>
                                                <template x-if="!iconSlugs[key]">
                                                    <span class="w-5 h-5 rounded-full bg-gray-100 flex items-center justify-center text-[10px] font-bold" x-text="name.charAt(0)"></span>
                                                </template>
                                                <span class="truncate max-w-full" x-text="name"></span>
                                            </button>
                                        </template>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-primary-text mb-1.5">Display label</label>
                                    <input type="text" x-model="draft.label" class="w-full rounded-lg border-border focus:ring-primary focus:border-primary bg-gray-50 text-sm" placeholder="e.g. WeChat">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-primary-text mb-1.5">Username, ID, number, email, or URL</label>
                                    <input type="text" x-model="draft.value" @input="modalError = ''" @keydown.enter.prevent="saveChannel()" class="w-full rounded-lg border-border focus:ring-primary focus:border-primary bg-gray-50 text-sm" :placeholder="draft.platform === 'wechat' ? 'Your WeChat ID' : draft.platform === 'telegram' ? '@username or https://t.me/username' : 'Handle or link'">
                                    <p x-show="modalError" x-text="modalError" class="text-xs text-danger mt-1.5"></p>
                                </div>
                                <label class="inline-flex items-center cursor-pointer">
                                    <input type="checkbox" x-model="draft.enabled" class="rounded border-border text-primary focus:ring-primary w-5 h-5">
                                    <span class="ml-2 text-sm font-medium text-primary-text">Show this channel on the storefront</span>
                                </label>
                            </div>

                            <div class="flex justify-end gap-3 px-5 sm:px-6 py-4 bg-gray-50 border-t border-border">
                                <button type="button" @click="channelModal = false" class="px-4 py-2 border border-border rounded-lg text-sm font-medium text-secondary-text hover:bg-white transition">Cancel</button>
                                <button type="button" @click="saveChannel()" class="px-5 py-2 bg-primary text-white rounded-lg text-sm font-medium hover:bg-primary-hover transition" x-text="editingIndex === null ? 'Add channel' : 'Save channel'"></button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Telegram Alerts --}}
                <div x-show="workspace === 'telegram'" x-cloak>
                    <h3 class="text-lg font-heading font-bold text-dark mb-1">Telegram Automated Notifications</h3>
                    <p class="text-sm text-secondary-text mb-6">Receive instant alerts when a new lead or contact is submitted.</p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label for="telegram_bot_token" class="block text-sm font-medium text-primary-text mb-2">Bot Token (from BotFather)</label>
                            <input type="text" name="telegram_bot_token" id="telegram_bot_token" value="{{ old('telegram_bot_token', $settings['telegram_bot_token'] ?? '') }}" class="w-full rounded-lg border-border focus:ring-primary focus:border-primary shadow-sm bg-gray-50 text-sm" placeholder="e.g. 123456789:ABCdefGHIjklMNOpqrSTUvwxYZ">
                        </div>

                        <div>
                            <label for="telegram_chat_id" class="block text-sm font-medium text-primary-text mb-2">Chat ID</label>
                            <input type="text" name="telegram_chat_id" id="telegram_chat_id" value="{{ old('telegram_chat_id', $settings['telegram_chat_id'] ?? '') }}" class="w-full rounded-lg border-border focus:ring-primary focus:border-primary shadow-sm bg-gray-50 text-sm" placeholder="e.g. 987654321">
                        </div>
                    </div>
                </div>

                {{-- USDT Wallets --}}
                <div x-show="workspace === 'payments'" x-cloak class="space-y-6">
                    <div><h3 class="text-lg font-heading font-bold text-dark mb-1">Checkout and commission</h3>
                    <p class="text-sm text-secondary-text">Paystack keys are kept in the hosting environment. Use the Paystack test secret key during testing; checkout only activates when a secret key is configured.</p></div>
                    <label class="inline-flex items-center cursor-pointer"><input type="checkbox" name="paystack_payments_enabled" value="1" class="rounded border-border text-primary shadow-sm focus:ring-primary w-5 h-5" {{ old('paystack_payments_enabled', $settings['paystack_payments_enabled']) == '1' ? 'checked' : '' }}><span class="ml-2 text-sm font-medium text-primary-text">Enable Paystack checkout (USD)</span></label>
                    <label class="block max-w-sm"><span class="mb-2 block text-sm font-medium text-primary-text">Marketplace commission (%)</span><input type="number" name="marketplace_commission_percent" min="0" max="50" step="0.01" required value="{{ old('marketplace_commission_percent', $settings['marketplace_commission_percent']) }}" class="w-full rounded-lg border-border focus:ring-primary focus:border-primary shadow-sm bg-gray-50 text-sm"><span class="mt-1 block text-xs text-secondary-text">Applied to new orders; current default is 0%.</span></label>
                </div>

                <div x-show="workspace === 'usdt'" x-cloak>
                    <h3 class="text-lg font-heading font-bold text-dark mb-1">USDT Payment Wallets</h3>
                    <p class="text-sm text-secondary-text mb-6">Paste your receiving address for each network you accept. Only networks with an address appear at checkout.</p>

                    <div class="mb-6">
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="usdt_payments_enabled" value="1" class="rounded border-border text-primary shadow-sm focus:ring-primary w-5 h-5" {{ old('usdt_payments_enabled', $settings['usdt_payments_enabled']) == '1' ? 'checked' : '' }}>
                            <span class="ml-2 text-sm font-medium text-primary-text">Enable USDT checkout on the storefront</span>
                        </label>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        @foreach($usdtNetworks as $network)
                            <div class="rounded-xl border border-border bg-secondary-bg/40 p-4">
                                <label for="{{ $network['setting_key'] }}" class="block text-sm font-semibold text-primary-text mb-1">
                                    {{ $network['label'] }}
                                    @if(!empty($network['recommended']))
                                        <span class="ml-1 text-[10px] uppercase tracking-wide text-primary font-bold">Recommended</span>
                                    @endif
                                </label>
                                <p class="text-xs text-secondary-text mb-2">{{ $network['fee_note'] }} · {{ $network['address_hint'] }}</p>
                                <input type="text" name="{{ $network['setting_key'] }}" id="{{ $network['setting_key'] }}" value="{{ old($network['setting_key'], $settings[$network['setting_key']] ?? '') }}" class="w-full rounded-lg border-border focus:ring-primary focus:border-primary shadow-sm bg-white text-sm font-mono" placeholder="Wallet address">
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Blockchain APIs --}}
                <div x-show="workspace === 'blockchain'" x-cloak>
                    <h3 class="text-lg font-heading font-bold text-dark mb-1">Blockchain Auto-Verification</h3>
                    <p class="text-sm text-secondary-text mb-4">
                        Built and ready to integrate. Leave disabled to keep manual admin confirmation (current default).
                        When enabled with API keys, submitted TX hashes are verified on-chain automatically.
                    </p>

                    @php
                        $modeStyles = [
                            'manual' => 'bg-secondary-bg text-secondary-text border-border',
                            'auto' => 'bg-success/10 text-success border-success/20',
                        ];
                        $summaryStyle = $modeStyles[$blockchainSummary['mode']] ?? $modeStyles['manual'];
                    @endphp

                    <div class="mb-6 rounded-xl border px-4 py-3 text-sm {{ $summaryStyle }}">
                        <p class="font-semibold">{{ $blockchainSummary['status_label'] }}</p>
                        <p class="text-xs mt-1 opacity-90">
                            {{ $blockchainSummary['wallet_networks'] }} wallet(s) configured ·
                            {{ $blockchainSummary['ready_networks'] }} network(s) ready for auto-verify
                        </p>
                    </div>

                    <div class="mb-6">
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="blockchain_auto_verify_enabled" value="1" class="rounded border-border text-primary shadow-sm focus:ring-primary w-5 h-5" {{ old('blockchain_auto_verify_enabled', $settings['blockchain_auto_verify_enabled']) == '1' ? 'checked' : '' }}>
                            <span class="ml-2 text-sm font-medium text-primary-text">Enable automatic on-chain verification after TX submit</span>
                        </label>
                        <p class="text-xs text-secondary-text mt-2 ml-7">Requires explorer API keys below. Without keys, orders still use manual confirmation.</p>
                    </div>

                    <div class="mb-6">
                        <h4 class="text-sm font-semibold text-primary-text mb-3">Network readiness</h4>
                        <div class="rounded-xl border border-border overflow-hidden divide-y divide-border">
                            @foreach($blockchainReadiness as $row)
                                <div class="flex items-center justify-between gap-3 px-4 py-3 bg-white text-sm">
                                    <div>
                                        <span class="font-medium text-primary-text">{{ $row['label'] }}</span>
                                        @if($row['provider'])
                                            <span class="block text-xs text-secondary-text">{{ $row['provider'] }}</span>
                                        @endif
                                    </div>
                                    <div class="flex items-center gap-2 flex-shrink-0">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-medium {{ $row['wallet_configured'] ? 'bg-success/10 text-success' : 'bg-gray-100 text-secondary-text' }}">
                                            {{ $row['wallet_configured'] ? 'Wallet set' : 'No wallet' }}
                                        </span>
                                        <span class="px-2 py-0.5 rounded text-[10px] font-medium {{ $row['ready'] ? 'bg-success/10 text-success' : 'bg-warning/10 text-warning' }}">
                                            {{ $row['ready'] ? 'API ready' : 'API missing' }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <h4 class="text-sm font-semibold text-primary-text mb-3">Explorer API keys</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            @foreach($blockchainProviders as $providerKey => $provider)
                                <div class="rounded-xl border border-border bg-secondary-bg/40 p-4">
                                    <label for="{{ $provider['setting_key'] }}" class="block text-sm font-semibold text-primary-text mb-1">
                                        {{ $provider['label'] }}
                                    </label>
                                    <p class="text-xs text-secondary-text mb-2">Used for on-chain TX verification on matching networks.</p>
                                    <input type="password" name="{{ $provider['setting_key'] }}" id="{{ $provider['setting_key'] }}" value="{{ old($provider['setting_key'], $settings[$provider['setting_key']] ?? '') }}" autocomplete="off" class="w-full rounded-lg border-border focus:ring-primary focus:border-primary shadow-sm bg-white text-sm font-mono" placeholder="Paste API key">
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Footer --}}
                <div x-show="workspace === 'footer'" x-cloak>
                    <h3 class="text-lg font-heading font-bold text-dark mb-1">Footer</h3>
                    <p class="text-sm text-secondary-text mb-6">About text shown in the storefront footer.</p>

                    <div>
                        <label for="footer_text" class="block text-sm font-medium text-primary-text mb-2">Footer About Text</label>
                        <textarea name="footer_text" id="footer_text" rows="3" class="w-full rounded-lg border-border focus:ring-primary focus:border-primary shadow-sm bg-gray-50 text-sm">{{ old('footer_text', $settings['footer_text']) }}</textarea>
                    </div>
                </div>

                <div class="flex justify-end pt-6 mt-8 border-t border-border">
                    <button type="submit" class="bg-primary text-white px-8 py-3 rounded-lg font-medium hover:bg-primary-hover transition shadow-sm">
                        Save All Settings
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
