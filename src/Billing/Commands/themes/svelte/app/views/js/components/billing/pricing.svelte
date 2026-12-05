<script>
    import { page } from "@inertiajs/svelte";

    // Access props from the page store
    const auth = $page.props.auth;
    const billing = $page.props.billing;

    const periods = billing.periods || [];
    const tiers = Object.values(billing.tiers || {});
    const currentPlan = auth.user.subscription?.plan_id ?? null;
    const subscribed = Boolean(auth.user.hasSubscription);

    let billingInterval = periods[0];

    $: visible = tiers.filter((tier) => tier.billingPeriod === billingInterval);

    $: columns =
        visible.length === 1
            ? "lg:max-w-md"
            : visible.length === 2
              ? "lg:max-w-4xl lg:grid-cols-2"
              : "lg:grid-cols-3";

    // Billing formats each price in your display currency
    function price(tier) {
        return tier.formattedPrice ?? `${tier.currencySymbol ?? ""}${tier.price ?? 0}`;
    }

    // monthly becomes month, yearly becomes year
    function unit(period) {
        return period === "daily" ? "day" : period.replace(/ly$/, "");
    }

    function label(period) {
        return period.charAt(0).toUpperCase() + period.slice(1);
    }

    function note(tier, period) {
        return tier.trialDays && !subscribed
            ? `${tier.trialDays} days free, then ${price(tier)} a ${unit(period)}.`
            : "Cancel any time.";
    }

    function setBillingInterval(interval) {
        billingInterval = interval;
    }
</script>

<!--
    Your plans, read from the tiers in config/billing.php.
    The colours come from the app theme in app/views/css/app.css.
-->
<section class="mx-auto w-full max-w-6xl px-4 py-16 sm:px-6">
    <div class="mx-auto max-w-2xl text-center">
        <h2 class="text-4xl font-semibold sm:text-5xl">Choose your plan</h2>
        <p class="mt-4 text-lg text-muted-foreground">
            {subscribed
                ? "Switch plans whenever your needs change."
                : "Pick the plan that fits. You can switch later."}
        </p>

        {#if periods.length > 1}
            <div
                class="mt-10 inline-flex items-center gap-1 rounded-full border bg-card p-1 dark:bg-white/[0.04]"
                role="group"
                aria-label="Billing period"
            >
                {#each periods as period (period)}
                    <button
                        type="button"
                        aria-pressed={billingInterval === period}
                        class="inline-flex h-9 items-center rounded-full px-4 text-sm font-medium text-muted-foreground transition-colors aria-pressed:bg-foreground aria-pressed:text-background"
                        on:click={() => setBillingInterval(period)}
                    >
                        {label(period)}
                    </button>
                {/each}
            </div>
        {/if}
    </div>

    <ul class="mx-auto mt-12 grid max-w-md gap-4 lg:max-w-none {columns}">
        {#each visible as tier (tier.id)}
            {@const popular = Boolean(tier.popular)}
            {@const soft = popular ? "opacity-70" : "text-muted-foreground"}

            <li
                class="flex flex-col rounded-xl border p-6 sm:p-8 {popular
                    ? 'border-foreground bg-foreground text-background'
                    : 'bg-card dark:bg-white/[0.04]'}"
            >
                <div class="flex items-start justify-between gap-4">
                    <h3 class="text-2xl font-semibold">{tier.name}</h3>
                    {#if popular}
                        <span
                            class="inline-flex h-7 shrink-0 items-center rounded-full bg-primary px-3 text-sm font-semibold text-primary-foreground"
                        >
                            Most popular
                        </span>
                    {/if}
                </div>
                <p class="mt-1 {soft}">{tier.description ?? ""}</p>

                <p class="mt-8 flex items-baseline gap-2">
                    <span
                        class="font-display text-5xl font-semibold tracking-tight tabular-nums"
                    >
                        {price(tier)}
                    </span>
                    <span class="text-sm {soft}">
                        a {unit(billingInterval)}, plus tax
                    </span>
                </p>

                {#if currentPlan === tier.id}
                    <span
                        class="mt-8 inline-flex h-11 items-center justify-center gap-2 rounded-md border px-5 text-sm font-semibold {popular
                            ? 'border-background/30'
                            : ''}"
                    >
                        <svg
                            class="size-4"
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2.5"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path d="M20 6 9 17l-5-5"></path>
                        </svg>
                        Your current plan
                    </span>
                {:else}
                    <a
                        href={tier.link || "#"}
                        class="mt-8 inline-flex h-11 items-center justify-center rounded-md px-5 text-sm font-semibold transition-colors {popular
                            ? 'bg-primary text-primary-foreground hover:bg-primary/90'
                            : 'border hover:bg-accent'}"
                    >
                        {subscribed ? "Switch to " : "Choose "}{tier.name}
                    </a>
                {/if}

                <p class="mt-3 text-center text-sm {soft}">
                    {note(tier, billingInterval)}
                </p>

                <ul
                    class="mt-8 grid gap-4 border-t pt-8 text-sm {popular
                        ? 'border-background/20'
                        : ''}"
                >
                    {#each tier.features || [] as feature}
                        <li class="flex items-start gap-3">
                            <svg
                                class="mt-0.5 size-4 shrink-0 {popular
                                    ? 'text-primary'
                                    : 'text-link'}"
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2.5"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <path d="M20 6 9 17l-5-5"></path>
                            </svg>
                            <span>
                                <span class="font-medium">
                                    {feature.title ?? feature.description ?? feature}
                                </span>
                                {#if feature.title && feature.description}
                                    <span class="mt-0.5 block {soft}">
                                        {feature.description}
                                    </span>
                                {/if}
                            </span>
                        </li>
                    {/each}
                </ul>
            </li>
        {/each}
    </ul>
</section>
