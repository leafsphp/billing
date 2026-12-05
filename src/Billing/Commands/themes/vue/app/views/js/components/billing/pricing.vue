<script setup>
import { ref, computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

const props = usePage().props;
const { auth, billing } = props;
const periods = billing.periods ?? [];
const billingInterval = ref(periods[0] ?? null);
const tiers = Object.values(billing.tiers ?? {});

const currentPlan = auth.user.subscription?.plan_id ?? null;
const subscribed = Boolean(auth.user.hasSubscription);

const visible = computed(() => tiers.filter((tier) => tier.billingPeriod === billingInterval.value));

const columns = computed(() => {
    if (visible.value.length === 1) return 'lg:max-w-md';
    if (visible.value.length === 2) return 'lg:max-w-4xl lg:grid-cols-2';
    return 'lg:grid-cols-3';
});

// Billing formats each price in your display currency
const price = (tier) => tier.formattedPrice ?? `${tier.currencySymbol ?? ''}${tier.price ?? 0}`;

// monthly becomes month, yearly becomes year
const unit = (period) => (period === 'daily' ? 'day' : String(period ?? '').replace(/ly$/, ''));

const label = (period) => period.charAt(0).toUpperCase() + period.slice(1);

const note = (tier) =>
    tier.trialDays && !subscribed
        ? `${tier.trialDays} days free, then ${price(tier)} a ${unit(billingInterval.value)}.`
        : 'Cancel any time.';

const muted = (tier) => (tier.popular ? 'opacity-70' : 'text-muted-foreground');
</script>

<template>
    <!--
        Your plans, read from the tiers in config/billing.php.
        The colours come from the app theme in app/views/css/app.css.
    -->
    <section class="mx-auto w-full max-w-6xl px-4 py-16 sm:px-6">
        <div class="mx-auto max-w-2xl text-center">
            <h2 class="text-4xl font-semibold sm:text-5xl">Choose your plan</h2>
            <p class="mt-4 text-lg text-muted-foreground">
                {{ subscribed ? 'Switch plans whenever your needs change.' : 'Pick the plan that fits. You can switch later.' }}
            </p>

            <div v-if="periods.length > 1"
                class="mt-10 inline-flex items-center gap-1 rounded-full border bg-card p-1 dark:bg-white/[0.04]" role="group"
                aria-label="Billing period">
                <button v-for="period in periods" :key="period" type="button" @click="billingInterval = period"
                    :aria-pressed="billingInterval === period ? 'true' : 'false'"
                    class="inline-flex h-9 cursor-pointer items-center rounded-full px-4 text-sm font-medium text-muted-foreground transition-colors aria-pressed:bg-foreground aria-pressed:text-background">
                    {{ label(period) }}
                </button>
            </div>
        </div>

        <ul class="mx-auto mt-12 grid max-w-md gap-4 lg:max-w-none" :class="columns">
            <li v-for="tier in visible" :key="tier.id" class="flex flex-col rounded-xl border p-6 sm:p-8"
                :class="tier.popular ? 'border-foreground bg-foreground text-background' : 'bg-card dark:bg-white/[0.04]'">
                <div class="flex items-start justify-between gap-4">
                    <h3 class="text-2xl font-semibold">{{ tier.name }}</h3>
                    <span v-if="tier.popular"
                        class="inline-flex h-7 shrink-0 items-center rounded-full bg-primary px-3 text-sm font-semibold text-primary-foreground">
                        Most popular
                    </span>
                </div>
                <p class="mt-1" :class="muted(tier)">{{ tier.description }}</p>

                <p class="mt-8 flex items-baseline gap-2">
                    <span class="font-display text-5xl font-semibold tracking-tight tabular-nums">{{ price(tier) }}</span>
                    <span class="text-sm" :class="muted(tier)">a {{ unit(billingInterval) }}, plus tax</span>
                </p>

                <span v-if="currentPlan === tier.id"
                    class="mt-8 inline-flex h-11 items-center justify-center gap-2 rounded-md border px-5 text-sm font-semibold"
                    :class="tier.popular ? 'border-background/30' : ''">
                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 6 9 17l-5-5"></path>
                    </svg>
                    Your current plan
                </span>

                <a v-else :href="tier.link || '#'"
                    class="mt-8 inline-flex h-11 items-center justify-center rounded-md px-5 text-sm font-semibold transition-colors"
                    :class="tier.popular ? 'bg-primary text-primary-foreground hover:bg-primary/90' : 'border hover:bg-accent'">
                    {{ (subscribed ? 'Switch to ' : 'Choose ') + tier.name }}
                </a>

                <p class="mt-3 text-center text-sm" :class="muted(tier)">{{ note(tier) }}</p>

                <ul class="mt-8 grid gap-4 border-t pt-8 text-sm" :class="tier.popular ? 'border-background/20' : ''">
                    <li v-for="(feature, index) in tier.features" :key="index" class="flex items-start gap-3">
                        <svg class="mt-0.5 size-4 shrink-0" :class="tier.popular ? 'text-primary' : 'text-link'"
                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 6 9 17l-5-5"></path>
                        </svg>
                        <span>
                            <span class="font-medium">{{ feature.title ?? feature.description ?? feature }}</span>
                            <span v-if="feature.title && feature.description" class="mt-0.5 block" :class="muted(tier)">
                                {{ feature.description }}
                            </span>
                        </span>
                    </li>
                </ul>
            </li>
        </ul>
    </section>
</template>
