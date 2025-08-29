<?php
require __DIR__ . '/db.php';
    
$result = $pdo->query("SELECT * FROM users");

?>


<!DOCTYPE html>
<html lang="en">
<head>
  <title>Bootstrap Example</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>
<body>

<div class="container">
  <h2>Horizontal form</h2>
  <form id="user-form" class="form-horizontal">
    <div class="form-group">
      <label class="control-label col-sm-2" for="name">Name:</label>
      <div class="col-sm-10">
        <input type="name" class="form-control" id="name" placeholder="Enter name" name="name">
      </div>
    </div>
    <div class="form-group">
      <label class="control-label col-sm-2" for="email">Email:</label>
      <div class="col-sm-10">
        <input type="email" class="form-control" id="email" placeholder="Enter email" name="email">
      </div>
    </div>
    <div class="form-group">
      <label class="control-label col-sm-2" for="pwd">Password:</label>
      <div class="col-sm-10">          
        <input type="password" class="form-control" id="pwd" placeholder="Enter password" name="pwd">
      </div>
    </div>
    <div class="form-group">        
      <div class="col-sm-offset-2 col-sm-10">
        <div class="checkbox">
          <label><input type="checkbox" name="remember"> Remember me</label>
        </div>
      </div>
    </div>
    <div class="form-group">        
      <div class="col-sm-offset-2 col-sm-10">
        <button type="submit" class="btn btn-default">Submit</button>
      </div>
    </div>
  </form>

  <form id="payment-form">
      <div id="card-element"><!-- Stripe Element will be mounted here --></div>
      <button id="submit">Pay $10</button>
      <input type="number" id="amount" name="amount" placeholder="Enter amount">
      <div id="error-message"></div>
  </form>


</div>

<div class="container">
  <h2>Bordered Table</h2>
  <p>The .table-bordered class adds borders to a table:</p>            
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Firstname</th>
        <th>Email</th>
        <th>Date</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
        <?php
        while ($row = $result->fetch()) {
          $users[] = $row;
          ?>

          <tr>
            <td><?php echo $row['name'] ?></td>
            <td><?php echo $row['email'] ?></td>
            <td><?php echo $row['created_at'] ?></td>
            <td><a onclick="deleteUser('<?php echo $row['id'] ?>')" href="javascript:void(0)">Delete</a></td>
          </tr>

       <?php } ?>
      
     
    </tbody>
  </table>
</div>

</body>
</html>


<script src="https://js.stripe.com/v3/"></script>





<script>
const stripe = Stripe(""); // Your publishable key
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



const userForm = document.getElementById('user-form');
userForm.addEventListener('submit', async (e) => {
    e.preventDefault();

    // 1. Create payment intent on your server
    // const res = await fetch('stripe_payment.php');

    // const data = await res.json();

    const name = document.getElementById('name').value; // Get amount from input
    const email = document.getElementById('email').value; // Get amount from input

    // Send amount to server
    const res = await fetch('api/users.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ name: name, email: email })
    });
    
    const data = await res.json();

    window.location.reload();

    // 2. Confirm payment with card details
    // const result = await stripe.confirmCardPayment(data.clientSecret, {
    //     payment_method: {
    //         card: card,
    //     }
    // });

    // if (result.error) {
    //     document.getElementById('error-message').textContent = result.error.message;
    // } else {
    //     if (result.paymentIntent.status === 'succeeded') {
    //         alert('Payment Successful!');
    //     }
    // }
});

async function deleteUser(userId){
   const res = await fetch('api/users.php', {
        method: 'DELETE',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: userId })
    });

   // Reloads the current page
   window.location.reload();
}

</script>


