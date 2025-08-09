<?php

include '../components/connect.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:admin_login.php');
   exit;
}

if(isset($_POST['update_payment'])){
   $order_id = $_POST['order_id'];
   $payment_status = filter_var($_POST['payment_status'], FILTER_SANITIZE_STRING);
   $update_payment = $conn->prepare("UPDATE `orders` SET payment_status = ? WHERE id = ?");
   $update_payment->execute([$payment_status, $order_id]);
   $message[] = 'Payment status updated!';
}

if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   $delete_order = $conn->prepare("DELETE FROM `orders` WHERE id = ?");
   $delete_order->execute([$delete_id]);
   header('location:placed_orders.php');
   exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8" />
   <meta http-equiv="X-UA-Compatible" content="IE=edge" />
   <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   <title>Placed Orders</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" />
   <link rel="stylesheet" href="../css/admin_style.css" />

   <style>
      /* Table styling matching your theme */
      table {
         width: 100%;
         border-collapse: collapse;
         margin-top: 2rem;
         font-family: 'Nunito', sans-serif;
         background-color: var(--white);
         box-shadow: var(--box-shadow);
         border-radius: .5rem;
         overflow: hidden;
      }

      thead {
         background-color: var(--main-color);
         color: var(--white);
         text-transform: uppercase;
         font-weight: 600;
         font-size: 1.6rem;
      }

      thead th {
      color: #fff ;
      }
      th, td {
         padding: 1.2rem 1.5rem;
         border-bottom: 1px solid var(--light-bg);
         font-size: 1.6rem;
         color: var(--black);
         vertical-align: middle;
      }

      tbody tr:hover {
         background-color: var(--light-bg);
      }

      /* Style the form inside table cells */
      form {
         margin: 0;
      }

      select.select {
         padding: 0.5rem 1rem;
         font-size: 1.5rem;
         border-radius: .5rem;
         border: 1px solid var(--main-color);
         outline: none;
         color: var(--black);
         background-color: var(--white);
         cursor: pointer;
      }

      .flex-btn {
         display: flex;
         gap: 0.5rem;
         margin-top: 0.5rem;
      }

      .option-btn {
         background-color: var(--orange);
         color: var(--white);
         padding: 0.6rem 1.2rem;
         border-radius: .5rem;
         border: none;
         font-size: 1.5rem;
         cursor: pointer;
         transition: background-color 0.3s ease;
      }

      .option-btn:hover {
         background-color: #c1770d;
      }

      .delete-btn {
         background-color: var(--red);
         color: var(--white);
         padding: 0.6rem 1.2rem;
         border-radius: .5rem;
         font-size: 1.5rem;
         text-decoration: none;
         display: inline-flex;
         align-items: center;
         justify-content: center;
         transition: background-color 0.3s ease;
      }

      .delete-btn:hover {
         background-color: #b03a2e;
      }

      .empty {
         padding: 1.5rem;
         background-color: var(--white);
         border: var(--border);
         box-shadow: var(--box-shadow);
         text-align: center;
         color: var(--red);
         border-radius: .5rem;
         font-size: 2rem;
         text-transform: capitalize;
         margin-top: 2rem;
      }
   </style>

</head>
<body>

<?php include '../components/admin_header.php'; ?>

<section class="orders">

   <h1 class="heading">Placed Orders</h1>

   <?php
      $select_orders = $conn->prepare("SELECT * FROM `orders`");
      $select_orders->execute();
      if($select_orders->rowCount() > 0){
   ?>

   <table>
      <thead>
         <tr>
            <th>Placed On</th>
            <th>Name</th>
            <th>Number</th>
            <th>Address</th>
            <th>Total Products</th>
            <th>Total Price (LKR)</th>
            <th>Payment Method</th>
            <th>Payment Status</th>
            <th>Actions</th>
         </tr>
      </thead>
      <tbody>
         <?php while($fetch_orders = $select_orders->fetch(PDO::FETCH_ASSOC)){ ?>
         <tr>
            <td><?= htmlspecialchars($fetch_orders['placed_on']); ?></td>
            <td><?= htmlspecialchars($fetch_orders['name']); ?></td>
            <td><?= htmlspecialchars($fetch_orders['number']); ?></td>
            <td><?= htmlspecialchars($fetch_orders['address']); ?></td>
            <td><?= htmlspecialchars($fetch_orders['total_products']); ?></td>
            <td>LKR.<?= number_format($fetch_orders['total_price'], 2); ?></td>
            <td><?= htmlspecialchars($fetch_orders['method']); ?></td>
            <td>
               <form action="" method="post">
                  <input type="hidden" name="order_id" value="<?= $fetch_orders['id']; ?>">
                  <select name="payment_status" class="select" required>
                     <option value="" disabled selected><?= htmlspecialchars($fetch_orders['payment_status']); ?></option>
                     <option value="pending">Pending</option>
                     <option value="completed">Completed</option>
                  </select>
                  <div class="flex-btn">
                     <input type="submit" value="Update" class="option-btn" name="update_payment">
                     <a href="placed_orders.php?delete=<?= $fetch_orders['id']; ?>" class="delete-btn" onclick="return confirm('Delete this order?');">Delete</a>
                  </div>
               </form>
            </td>
         </tr>
         <?php } ?>
      </tbody>
   </table>

   <?php
      } else {
         echo '<p class="empty">No orders placed yet!</p>';
      }
   ?>

</section>

<script src="../js/admin_script.js"></script>

</body>
</html>
