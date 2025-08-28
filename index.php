<?php
require __DIR__ . '/db.php';

?>

<script src="https://js.stripe.com/v3/"></script>

<form id="payment-form">
  <div id="card-element"><!-- Stripe Element will be mounted here --></div>
  <button id="submit">Pay $10</button>
  <input type="number" id="amount" name="amount" placeholder="Enter amount">
  <div id="error-message"></div>
</form>

<script>
const stripe = Stripe("pk_test_51RuwolDNnyN2gYAyLDvFxF7tcdlUE6uOsvdrCTlJMFW2QOZBoql6hnC3Y4VvhzadEWw1OHpy62kWmyh7z8SIaeBR00FotjwKYB"); // Your publishable key
const elements = stripe.elements();
const card = elements.create('card');
card.mount('#card-element');

const form = document.getElementById('payment-form');
form.addEventListener('submit', async (e) => {
    e.preventDefault();

    // 1. Create payment intent on your server
    // const res = await fetch('stripe_payment.php');

    // const data = await res.json();

    const amount = document.getElementById('amount').value; // Get amount from input

    // Send amount to server
    const res = await fetch('stripe_payment.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ amount: amount })
    });
    
    const data = await res.json();

    // 2. Confirm payment with card details
    const result = await stripe.confirmCardPayment(data.clientSecret, {
        payment_method: {
            card: card,
        }
    });

    if (result.error) {
        document.getElementById('error-message').textContent = result.error.message;
    } else {
        if (result.paymentIntent.status === 'succeeded') {
            alert('Payment Successful!');
        }
    }
});
</script>


