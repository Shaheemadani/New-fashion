<?php

include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>About</title>

   <link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css" />
   
   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<?php include 'components/user_header.php'; ?>

<section class="about">

   <div class="row">

      <div class="image">
         <img src="images/aboutus.jpeg" alt="">
      </div>

      <div class="content">
         <h3>OUR STORY</h3>
         <p>Welcome to NEW FASHION! Founded with a passion for style and quality, 
            we are proud to bring Sri Lanka a fresh collection of trendy and comfortable clothing.
             At NEW FASHION, we believe that fashion is a way to express yourself every day.
             Our carefully chosen pieces blend modern trends with timeless appeal to help you look and feel your best. 
             Thank you for joining us on this exciting journey — we’re here to make your wardrobe truly shine!
</p>

       
         <a href="contact.php" class="btn">Contact Us</a>
      </div>

   </div>

</section>

<section class="reviews">
   
   <h1 class="heading">Client's Reviews.</h1>

   <div class="swiper reviews-slider">

   <div class="swiper-wrapper">

      <div class="swiper-slide slide">
         <img src="images/img2.jpg" alt="">
         <p> Posh Paragon is my go-to for trendy and stylish clothes. I love their collection – it’s always on point and up-to-date with the latest fashion. The quality of the fabrics is fantastic, and every time I shop here, I feel like I’m getting something unique. Highly recommend!</p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3> <a href="https://www.facebook.com/profile.php?id=100083292714419" target="_blank">lee</a></h3>
      </div>

      <div class="swiper-slide slide">
         <img src="images/img3.jpg" alt="">
         <p>I had the best experience shopping at Posh Paragon. The website was easy to navigate, and my order arrived quickly. The clothes fit like a dream, and I’ve received so many compliments every time I wear something from here. Will definitely be back!"</p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3><a href="https://www.facebook.com/profile.php?id=100075602340579" target="_blank">Nora</a></h3>
      </div>

      <div class="swiper-slide slide">
         <img src="images/img4.jpg" alt="">
         <p>"The service at Posh Paragon is outstanding. I’ve been shopping here for months, and the staff is always so helpful, offering styling tips and assisting me with finding the perfect pieces for any occasion. Plus, the clothing fits perfectly and lasts a long time!"</p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3><a href="https://www.facebook.com/kaushalsah135790" target="_blank">Vikta</a></h3>
      </div>

      <div class="swiper-slide slide">
         <img src="images/img5.jpg" alt="">
         <p>"I was looking for something sophisticated yet trendy, and Posh Paragon delivered! Their collections are so chic, and I love that they offer a range of sizes. Shopping here always feels like a treat."

</p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3><a href="https://www.facebook.com/fuccheekta.moh.1" target="_blank">Jesman</a></h3>
      </div>

      <div class="swiper-slide slide">
         <img src="images/img6.jpg" alt="">
         <p>I absolutely adore Posh Paragon. Every time I walk into their store (or browse online), I find something new that I love. The clothes are so comfortable and always make me feel confident. Truly a store that knows how to make every customer feel special!"</p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3><a href="https://www.facebook.com/ranjitchaudhary159" target="_blank">Ranjit Chaudhary</a></h3>
      </div>

      <div class="swiper-slide slide">
         <img src="images/img7.jpg" alt="">
         <p>I’ve been shopping at Posh Paragon for months, and every purchase has exceeded my expectations. Their clothing is not only stylish but incredibly comfortable. I always find something that fits my style perfectly, and the customer service is top-notch. Posh Paragon is definitely my favorite place to shop!"

Let me know if you need any more reviews or help with anything else!</p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3><a href="https://www.facebook.com/pra.x.nil"  target="_blank">Get</a></h3>
      </div>

   </div>

   <div class="swiper-pagination"></div>

   </div>

</section>









<?php include 'components/footer.php'; ?>

<script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>

<script src="js/script.js"></script>

<script>

var swiper = new Swiper(".reviews-slider", {
   loop:true,
   spaceBetween: 20,
   pagination: {
      el: ".swiper-pagination",
      clickable:true,
   },
   breakpoints: {
      0: {
        slidesPerView:1,
      },
      768: {
        slidesPerView: 2,
      },
      991: {
        slidesPerView: 3,
      },
   },
});

</script>

</body>
</html>