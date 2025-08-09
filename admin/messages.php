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
   $delete_message = $conn->prepare("DELETE FROM `messages` WHERE id = ?");
   $delete_message->execute([$delete_id]);
   header('location:messages.php');
   exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8" />
   <meta http-equiv="X-UA-Compatible" content="IE=edge" />
   <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   <title>Messages</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" />
   <link rel="stylesheet" href="../css/admin_style.css" />

   <style>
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
         vertical-align: top;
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
         text-decoration: none;
         display: inline-block;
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

      td.message-cell {
      max-width: 400px;
      max-height: 6rem;      
      overflow: auto;         
      white-space: pre-wrap;  
      word-wrap: break-word;  
}

   </style>
</head>
<body>

<?php include '../components/admin_header.php'; ?>

<section class="contacts">

   <h1 class="heading">Messages</h1>

   <?php
      $select_messages = $conn->prepare("SELECT * FROM `messages`");
      $select_messages->execute();
      if($select_messages->rowCount() > 0){
   ?>

   <table>
      <thead>
         <tr>
            <th>User ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Number</th>
            <th>Message</th>
            <th>Action</th>
         </tr>
      </thead>
      <tbody>
         <?php while($fetch_message = $select_messages->fetch(PDO::FETCH_ASSOC)){ ?>
         <tr>
            <td><?= htmlspecialchars($fetch_message['user_id']); ?></td>
            <td><?= htmlspecialchars($fetch_message['name']); ?></td>
            <td><?= htmlspecialchars($fetch_message['email']); ?></td>
            <td><?= htmlspecialchars($fetch_message['number']); ?></td>
            <td class="message-cell"><?= nl2br(htmlspecialchars($fetch_message['message'])); ?></td>
            <td>
               <a href="messages.php?delete=<?= $fetch_message['id']; ?>" onclick="return confirm('Delete this message?');" class="delete-btn">Delete</a>
            </td>
         </tr>
         <?php } ?>
      </tbody>
   </table>

   <?php
      } else {
         echo '<p class="empty">You have no messages</p>';
      }
   ?>

</section>

<script src="../js/admin_script.js"></script>

</body>
</html>
