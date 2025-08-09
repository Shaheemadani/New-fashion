<?php

include '../components/connect.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:admin_login.php');
}

if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   $delete_user = $conn->prepare("DELETE FROM `users` WHERE id = ?");
   $delete_user->execute([$delete_id]);
   $delete_orders = $conn->prepare("DELETE FROM `orders` WHERE user_id = ?");
   $delete_orders->execute([$delete_id]);
   $delete_messages = $conn->prepare("DELETE FROM `messages` WHERE user_id = ?");
   $delete_messages->execute([$delete_id]);
   $delete_cart = $conn->prepare("DELETE FROM `cart` WHERE user_id = ?");
   $delete_cart->execute([$delete_id]);
   $delete_wishlist = $conn->prepare("DELETE FROM `wishlist` WHERE user_id = ?");
   $delete_wishlist->execute([$delete_id]);
   header('location:users_accounts.php');
   exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8" />
   <meta http-equiv="X-UA-Compatible" content="IE=edge" />
   <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   <title>User Accounts</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" />
   <link rel="stylesheet" href="../css/admin_style.css" />

   <style >
      /* Table styles matching your theme */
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
}

tbody tr:hover {
   background-color: var(--light-bg);
}

.delete-btn {
   background-color: var(--red);
   color: var(--white);
   padding: 0.6rem 1.2rem;
   border-radius: .5rem;
   font-size: 1.5rem;
   display: inline-block;
   transition: background-color 0.3s ease;
}

.delete-btn:hover {
   background-color: #b03a2e; /* Darker red on hover */
   text-decoration: none;
   color: var(--white);
}
</style>
</head>
<body>

<?php include '../components/admin_header.php'; ?>

<section class="accounts">

   <h1 class="heading">User Accounts</h1>

   <?php
      $select_accounts = $conn->prepare("SELECT * FROM `users`");
      $select_accounts->execute();
      if($select_accounts->rowCount() > 0){
   ?>

   <table>
      <thead>
         <tr>
            <th>User ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Action</th>
         </tr>
      </thead>
      <tbody>
         <?php while($fetch_accounts = $select_accounts->fetch(PDO::FETCH_ASSOC)){ ?>
         <tr>
            <td><?= htmlspecialchars($fetch_accounts['id']); ?></td>
            <td><?= htmlspecialchars($fetch_accounts['name']); ?></td>
            <td><?= htmlspecialchars($fetch_accounts['email']); ?></td>
            <td>
               <a href="users_accounts.php?delete=<?= $fetch_accounts['id']; ?>" onclick="return confirm('Delete this account? This will also delete user related information.');" class="delete-btn">
                  Delete
               </a>
            </td>
         </tr>
         <?php } ?>
      </tbody>
   </table>

   <?php
      } else {
         echo '<p class="empty">No accounts available!</p>';
      }
   ?>

</section>

<script src="../js/admin_script.js"></script>

</body>
</html>
