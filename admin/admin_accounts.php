<?php

include '../components/connect.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:admin_login.php');
   exit;
}

if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   $delete_admins = $conn->prepare("DELETE FROM `admins` WHERE id = ?");
   $delete_admins->execute([$delete_id]);
   header('location:admin_accounts.php');
   exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8" />
   <meta http-equiv="X-UA-Compatible" content="IE=edge" />
   <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   <title>Admin Accounts</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" />
   <link rel="stylesheet" href="../css/admin_style.css" />

   <style>
      /* Add this CSS inside head or your admin_style.css */

      .add-admin-btn {
         display: inline-block;
         margin-bottom: 2rem;
         background-color: var(--orange);
         color: var(--white);
         padding: 1rem 2rem;
         font-size: 1.7rem;
         border-radius: .5rem;
         text-decoration: none;
         transition: background-color 0.3s ease;
      }

      .add-admin-btn:hover {
         background-color: #c1770d;
      }

      table {
         width: 100%;
         border-collapse: collapse;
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
         text-align: center;
      }

      tbody tr:hover {
         background-color: var(--light-bg);
      }

      td.actions-cell {
         width: 130px;
         white-space: nowrap;
         vertical-align: middle;
      }

      td.actions-cell a.option-btn,
      td.actions-cell a.delete-btn {
         display: block;
         margin-bottom: 0.4rem;
         padding: 0.4rem 0.8rem;
         font-size: 1.3rem;
         width: 100%;
         box-sizing: border-box;
         text-align: center;
         text-decoration: none;
         border-radius: .5rem;
         cursor: pointer;
         transition: background-color 0.3s ease;
      }

      td.actions-cell a:last-child {
         margin-bottom: 0;
      }

      .option-btn {
         background-color: var(--orange);
         color: var(--white);
      }

      .option-btn:hover {
         background-color: #c1770d;
      }

      .delete-btn {
         background-color: var(--red);
         color: var(--white);
      }

      .delete-btn:hover {
         background-color: #b03a2e;
      }

      .empty {
         margin-top: 2rem;
         padding: 1.5rem;
         background-color: var(--white);
         border: var(--border);
         box-shadow: var(--box-shadow);
         text-align: center;
         color: var(--red);
         border-radius: .5rem;
         font-size: 2rem;
         text-transform: capitalize;
      }
   </style>
</head>
<body>

<?php include '../components/admin_header.php'; ?>

<section class="accounts">

   <h1 class="heading">Admin Accounts</h1>

   <a href="register_admin.php" class="add-admin-btn">Add New Admin</a>

   <?php
      $select_accounts = $conn->prepare("SELECT * FROM `admins`");
      $select_accounts->execute();

      if($select_accounts->rowCount() > 0){
   ?>

   <table>
      <thead>
         <tr>
            <th>Admin ID</th>
            <th>Admin Name</th>
            <th>Actions</th>
         </tr>
      </thead>
      <tbody>
         <?php while($fetch_accounts = $select_accounts->fetch(PDO::FETCH_ASSOC)){ ?>
         <tr>
            <td><?= htmlspecialchars($fetch_accounts['id']); ?></td>
            <td><?= htmlspecialchars($fetch_accounts['name']); ?></td>
            <td class="actions-cell">
               <a href="admin_accounts.php?delete=<?= $fetch_accounts['id']; ?>" class="delete-btn" onclick="return confirm('Delete this account?')">Delete</a>
               <?php if($fetch_accounts['id'] == $admin_id): ?>
                  <a href="update_profile.php" class="option-btn">Update</a>
               <?php endif; ?>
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
