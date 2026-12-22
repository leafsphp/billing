<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <script src="https://cdn.paddle.com/paddle/v2/paddle.js"></script>
</head>

<body>
    <noscript>Checkout needs JavaScript to open.</noscript>

    <script>
        const transaction = new URLSearchParams(window.location.search).get('_ptxn');

        if (@json($paddle['environment']) === 'sandbox') {
            Paddle.Environment.set('sandbox');
        }

        // Paddle.js opens the checkout by itself when ?_ptxn= is in the address
        Paddle.Initialize({
            token: @json($paddle['token']),
            checkout: {
                settings: {
                    successUrl: window.location.origin + '/billing/callback?txn=' + encodeURIComponent(transaction ?? ''),
                },
            },
        });
    </script>
</body>

</html>
