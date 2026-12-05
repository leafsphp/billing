@php
    $subscription = auth()->user()->subscription();
    $hasSubscription = auth()->user()->hasSubscription();
    $planId = $subscription ? $subscription['plan_id'] : null;
    $periods = billing()->periods();
@endphp

{{--
    Your plans, read from the tiers in config/billing.php.
    The colours come from the app theme in app/views/css/app.css.
--}}
<section
    class="mx-auto w-full max-w-6xl px-4 py-16 sm:px-6"
    x-data="{
        tiers: {{ json_encode(array_values(billing()->tiers())) }},
        period: {{ json_encode($periods[0] ?? null) }},
        currentPlan: {{ json_encode($planId) }},
        subscribed: {{ json_encode((bool) $hasSubscription) }},
        get visible() {
            return this.tiers.filter((tier) => tier.billingPeriod === this.period);
        },
        // Billing formats each price in your display currency
        price(tier) {
            return tier.formattedPrice ?? `${tier.currencySymbol ?? ''}${tier.price ?? 0}`;
        },
        // monthly becomes month, yearly becomes year
        unit(period) {
            return period === 'daily' ? 'day' : period.replace(/ly$/, '');
        },
        note(tier) {
            return tier.trialDays && !this.subscribed
                ? `${tier.trialDays} days free, then ${this.price(tier)} a ${this.unit(this.period)}.`
                : 'Cancel any time.';
        },
    }">
    <div class="mx-auto max-w-2xl text-center">
        <h2 class="text-4xl font-semibold sm:text-5xl">Choose your plan</h2>
        <p class="mt-4 text-lg text-muted-foreground">
            {{ $hasSubscription ? 'Switch plans whenever your needs change.' : 'Pick the plan that fits. You can switch later.' }}
        </p>

        @if (count($periods) > 1)
            <div class="mt-10 inline-flex items-center gap-1 rounded-full border bg-card p-1 dark:bg-white/[0.04]"
                role="group" aria-label="Billing period">
                @foreach ($periods as $index => $period)
                    <button type="button" @click="period = '{{ $period }}'"
                        :aria-pressed="period === '{{ $period }}'" aria-pressed="{{ $index === 0 ? 'true' : 'false' }}"
                        class="inline-flex h-9 items-center rounded-full px-4 text-sm font-medium text-muted-foreground transition-colors aria-pressed:bg-foreground aria-pressed:text-background">
                        {{ ucfirst($period) }}
                    </button>
                @endforeach
            </div>
        @endif
    </div>

    <ul class="mx-auto mt-12 grid max-w-md gap-4 lg:max-w-none"
        :class="visible.length === 1 ? 'lg:max-w-md' : (visible.length === 2 ? 'lg:max-w-4xl lg:grid-cols-2' : 'lg:grid-cols-3')">
        <template x-for="tier in visible" :key="tier.id">
            <li class="flex flex-col rounded-xl border p-6 sm:p-8"
                :class="tier.popular ? 'border-foreground bg-foreground text-background' : 'bg-card dark:bg-white/[0.04]'">
                <div class="flex items-start justify-between gap-4">
                    <h3 class="text-2xl font-semibold" x-text="tier.name"></h3>
                    <span x-show="tier.popular"
                        class="inline-flex h-7 shrink-0 items-center rounded-full bg-primary px-3 text-sm font-semibold text-primary-foreground">
                        Most popular
                    </span>
                </div>
                <p class="mt-1" :class="tier.popular ? 'opacity-70' : 'text-muted-foreground'" x-text="tier.description"></p>

                <p class="mt-8 flex items-baseline gap-2">
                    <span class="font-display text-5xl font-semibold tracking-tight tabular-nums" x-text="price(tier)"></span>
                    <span class="text-sm" :class="tier.popular ? 'opacity-70' : 'text-muted-foreground'">
                        a <span x-text="unit(period)"></span>, plus tax
                    </span>
                </p>

                <template x-if="currentPlan === tier.id">
                    <span class="mt-8 inline-flex h-11 items-center justify-center gap-2 rounded-md border px-5 text-sm font-semibold"
                        :class="tier.popular ? 'border-background/30' : ''">
                        <svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 6 9 17l-5-5"></path>
                        </svg>
                        Your current plan
                    </span>
                </template>

                <template x-if="currentPlan !== tier.id">
                    <a :href="tier.link || '#'"
                        class="mt-8 inline-flex h-11 items-center justify-center rounded-md px-5 text-sm font-semibold transition-colors"
                        :class="tier.popular ? 'bg-primary text-primary-foreground hover:bg-primary/90' : 'border hover:bg-accent'">
                        <span x-text="(subscribed ? 'Switch to ' : 'Choose ') + tier.name"></span>
                    </a>
                </template>

                <p class="mt-3 text-center text-sm" :class="tier.popular ? 'opacity-70' : 'text-muted-foreground'" x-text="note(tier)"></p>

                <ul class="mt-8 grid gap-4 border-t pt-8 text-sm" :class="tier.popular ? 'border-background/20' : ''">
                    <template x-for="(feature, index) in tier.features" :key="index">
                        <li class="flex items-start gap-3">
                            <svg class="mt-0.5 size-4 shrink-0" :class="tier.popular ? 'text-primary' : 'text-link'"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 6 9 17l-5-5"></path>
                            </svg>
                            <span>
                                <span class="font-medium" x-text="feature.title ?? feature.description ?? feature"></span>
                                <span x-show="feature.title && feature.description" class="mt-0.5 block"
                                    :class="tier.popular ? 'opacity-70' : 'text-muted-foreground'" x-text="feature.description"></span>
                            </span>
                        </li>
                    </template>
                </ul>
            </li>
        </template>
    </ul>
</section>
