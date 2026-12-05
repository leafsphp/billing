import { useState } from "react";
import { usePage } from "@inertiajs/react";

// monthly becomes month, yearly becomes year
function unit(period) {
    return period === "daily" ? "day" : (period ?? "").replace(/ly$/, "");
}

// Billing formats each price in your display currency
function price(tier) {
    return tier.formattedPrice ?? `${tier.currencySymbol ?? ""}${tier.price ?? 0}`;
}

function Check({ className }) {
    return (
        <svg
            className={className}
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            strokeWidth="2.5"
            strokeLinecap="round"
            strokeLinejoin="round"
            aria-hidden="true"
        >
            <path d="M20 6 9 17l-5-5"></path>
        </svg>
    );
}

// Your plans, read from the tiers in config/billing.php.
// The colours come from the app theme in app/views/css/app.css.
export default function Pricing() {
    const { auth, billing } = usePage().props;
    const periods = billing.periods ?? [];
    const [period, setPeriod] = useState(periods[0] ?? null);

    const currentPlan = auth.user.subscription?.plan_id ?? null;
    const subscribed = Boolean(auth.user.hasSubscription);

    const visible = Object.values(billing.tiers ?? {}).filter(
        (tier) => tier.billingPeriod === period,
    );

    const note = (tier) =>
        tier.trialDays && !subscribed
            ? `${tier.trialDays} days free, then ${price(tier)} a ${unit(period)}.`
            : "Cancel any time.";

    const columns =
        visible.length === 1
            ? "lg:max-w-md"
            : visible.length === 2
              ? "lg:max-w-4xl lg:grid-cols-2"
              : "lg:max-w-none lg:grid-cols-3";

    return (
        <section className="mx-auto w-full max-w-6xl px-4 py-16 sm:px-6">
            <div className="mx-auto max-w-2xl text-center">
                <h2 className="text-4xl font-semibold sm:text-5xl">
                    Choose your plan
                </h2>
                <p className="mt-4 text-lg text-muted-foreground">
                    {subscribed
                        ? "Switch plans whenever your needs change."
                        : "Pick the plan that fits. You can switch later."}
                </p>

                {periods.length > 1 && (
                    <div
                        className="mt-10 inline-flex items-center gap-1 rounded-full border bg-card p-1 dark:bg-white/[0.04]"
                        role="group"
                        aria-label="Billing period"
                    >
                        {periods.map((option) => (
                            <button
                                key={option}
                                type="button"
                                onClick={() => setPeriod(option)}
                                aria-pressed={period === option}
                                className="inline-flex h-9 cursor-pointer items-center rounded-full px-4 text-sm font-medium text-muted-foreground transition-colors aria-pressed:bg-foreground aria-pressed:text-background"
                            >
                                {option.charAt(0).toUpperCase() +
                                    option.slice(1)}
                            </button>
                        ))}
                    </div>
                )}
            </div>

            <ul className={`mx-auto mt-12 grid max-w-md gap-4 ${columns}`}>
                {visible.map((tier) => {
                    const quiet = tier.popular
                        ? "opacity-70"
                        : "text-muted-foreground";

                    return (
                        <li
                            key={tier.id}
                            className={`flex flex-col rounded-xl border p-6 sm:p-8 ${tier.popular ? "border-foreground bg-foreground text-background" : "bg-card dark:bg-white/[0.04]"}`}
                        >
                            <div className="flex items-start justify-between gap-4">
                                <h3 className="text-2xl font-semibold">
                                    {tier.name}
                                </h3>
                                {tier.popular && (
                                    <span className="inline-flex h-7 shrink-0 items-center rounded-full bg-primary px-3 text-sm font-semibold text-primary-foreground">
                                        Most popular
                                    </span>
                                )}
                            </div>
                            <p className={`mt-1 ${quiet}`}>
                                {tier.description}
                            </p>

                            <p className="mt-8 flex items-baseline gap-2">
                                <span className="font-display text-5xl font-semibold tracking-tight tabular-nums">
                                    {price(tier)}
                                </span>
                                <span className={`text-sm ${quiet}`}>
                                    a {unit(period)}, plus tax
                                </span>
                            </p>

                            {currentPlan === tier.id ? (
                                <span
                                    className={`mt-8 inline-flex h-11 items-center justify-center gap-2 rounded-md border px-5 text-sm font-semibold ${tier.popular ? "border-background/30" : ""}`}
                                >
                                    <Check className="size-4" />
                                    Your current plan
                                </span>
                            ) : (
                                <a
                                    href={tier.link || "#"}
                                    className={`mt-8 inline-flex h-11 items-center justify-center rounded-md px-5 text-sm font-semibold transition-colors ${tier.popular ? "bg-primary text-primary-foreground hover:bg-primary/90" : "border hover:bg-accent"}`}
                                >
                                    {(subscribed ? "Switch to " : "Choose ") +
                                        tier.name}
                                </a>
                            )}

                            <p className={`mt-3 text-center text-sm ${quiet}`}>
                                {note(tier)}
                            </p>

                            <ul
                                className={`mt-8 grid gap-4 border-t pt-8 text-sm ${tier.popular ? "border-background/20" : ""}`}
                            >
                                {(tier.features ?? []).map((feature, index) => (
                                    <li
                                        key={index}
                                        className="flex items-start gap-3"
                                    >
                                        <Check
                                            className={`mt-0.5 size-4 shrink-0 ${tier.popular ? "text-primary" : "text-link"}`}
                                        />
                                        <span>
                                            <span className="font-medium">
                                                {feature.title ??
                                                    feature.description ??
                                                    feature}
                                            </span>
                                            {feature.title &&
                                                feature.description && (
                                                    <span
                                                        className={`mt-0.5 block ${quiet}`}
                                                    >
                                                        {feature.description}
                                                    </span>
                                                )}
                                        </span>
                                    </li>
                                ))}
                            </ul>
                        </li>
                    );
                })}
            </ul>
        </section>
    );
}
