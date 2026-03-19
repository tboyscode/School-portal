<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>Document</title>
</head>
<body>
  
  <header class="header">

    <a href="#" class="logo">Tope Schools</a>

    <div id="menu-icon">☰</div>

    <nav class="navbar">
      <a href="#home" class="active">Home</a>
      <a href="#about">About</a>
      <a href="#services">Services</a>
      <a href="auth/register_student.php">Register as a Student</a>
      <a href="auth/register_teacher.php">Register as a Teacher</a>
      <a href="auth/login.php">Login</a>
    </nav>

  </header>

  <!-- home section design -->
   <section class="home" id="home">
      <div class="home-content">
        <h3 class="welcome">Welcome To Our School</h3>

        <br>

        <h3>A Hub For <span>Knowlege, Innovation And Excellence</span></h3>
        <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Esse omnis, 
          quidem reiciendis eaque expedita excepturi laborum distinctio? Quod at,
          quidem architecto mollitia id praesentium iure, 
          repellendus tenetur quam nesciunt consectetur?</p>
          <div class="social-media">
            <a href="#"><img src="photos/facebook.png" alt=""></a>
            <a href="#"><img src="photos/instagram.png" alt=""></a>
            <a href="#"><img src="photos/tiktok.png" alt=""></a>
            <a href="#"><img src="photos/whatsapp.png" alt=""></a>
          </div>
          <a href="#" class="btn">Download CV</a>
      </div>

      <div class="home-img">
        <img src="photos/homeboy.png" alt="">
      </div>
   </section>

   <!-- about section design -->
    <section class="about" id="about">
      <div class="about-img">
        <img src="photos/about.png" alt="">
      </div>

      <div class="about-content">
        <h2 class="heading">About <span>Us</span></h2>
        <h3>Hub Of Knowlege</h3>
        <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit.
           Nisi, porro itaque! 
           Repellendus ducimus quas, aspernatur natus neque beatae nisi
          provident eaque debitis rem. Nostrum voluptas accusamus dolorum quam nisi eius!
          Lorem ipsum dolor sit amet consectetur, adipisicing elit.
           Nisi, porro itaque! 
           Repellendus ducimus quas, aspernatur natus neque beatae nisi
          provident eaque debitis rem. Nostrum voluptas accusamus dolorum quam nisi eius!</p>
          <a href="#" class="btn">Read More</a>
      </div>
    </section>

    <!-- service section design -->
     <section class="services" id="services">
      <h2 class="heading">Our <span>Attributes</span></h2>

      <div class="services-container">
        <div class="services-box">
          <img src="photos/teacher1.png" alt="">
          <h3>Dedication</h3>
          <p>
            Lorem ipsum dolor sit, amet consectetur 
            adipisicing elit. Odit aut id non provident, 
            voluptatum consequatur. Vitae magnam adipisci 
            hic numquam voluptatum! Eveniet sed at molestias 
          </p>
          <a href="#" class="btn">Read More</a>
        </div>

        <div class="services-box">
          <img src="photos/teacher2.png" alt="">
          <h3>Hardwork</h3>
          <p>
            Lorem ipsum dolor sit, amet consectetur 
            adipisicing elit. Odit aut id non provident, 
            voluptatum consequatur. Vitae magnam adipisci 
            hic numquam voluptatum! Eveniet sed at molestias 
          </p>
          <a href="#" class="btn">Read More</a>
        </div>

        <div class="services-box">
          <img src="photos/teacher3.png" alt="">
          <h3>Knowlege</h3>
          <p>
            Lorem ipsum dolor sit, amet consectetur 
            adipisicing elit. Odit aut id non provident, 
            voluptatum consequatur. Vitae magnam adipisci 
            hic numquam voluptatum! Eveniet sed at molestias 
          </p>
          <a href="#" class="btn">Read More</a>
        </div>
      </div>
     </section>

      <script>

let menuIcon = document.querySelector('#menu-icon');
let navbar = document.querySelector('.navbar');

menuIcon.onclick = () => {
    navbar.classList.toggle('active');
}

</script>

</body>
</html>
 