<div>
    <h1>Stripe Test</h1>
    <p>This is a test page for Stripe integration.</p>
    <form action="/create-checkout-session" method="POST">
        @csrf
        <button type="submit">Checkout</button>
    </form>
</div>
