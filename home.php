<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GDCKKK Website</title>
    <link rel="stylesheet" href="style.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="icon" type="image/png" href="images/logo4_4.png">
</head>

<body>
  <section class="header">
<?php include('header.php');?>

<div class="text-box">
        <h1>
         KHUSHAL KHAN KHATTAK DEGREE COLLEGE  <br>
        </h1>
        <P>
         <h3>  Khushal Khan Khattak Degree College is a reputable institution dedicated to academic excellence and holistic student development.<br>
Named after the legendary Pashto poet and warrior, the college upholds a legacy of cultural pride and intellectual pursuit.<br>
With a committed faculty and modern facilities, it offers quality education across various disciplines.<br>
The college fosters critical thinking, discipline, and leadership among its students. </h3> 

        </P>
        <a href="blog.php" class="hero-btn">Visit Us To Know More</a>

    </div>
    </section>


    
<!------------ COURSES WE OFFERS------->    
  
<h1>Courses We Offer</h1>

<section class="row">
 

  <div class="course-col">
    <h3>BS Computer Science</h3>
    <p>
     The BS Computer Science program at GDCKKK focuses on programming, data structures, and emerging technologies.
It equips students with the skills needed for software development, research, and IT industry careers. 
    </p>
  </div>
<div class="course-col">
  <h3>BS Economics</h3>
  <p>The BS Economics program provides a strong foundation in microeconomics, macroeconomics, and data analysis.
Students gain analytical and decision-making skills essential for roles in finance, policy, and research.</p>
</div>
  <div class="course-col">
    <h3>College-Level Courses</h3>
    <p>
      At the intermediate level, the college provides Arts and Science courses including Biology and Computer Science.
      These courses prepare students for higher education and develop core subject knowledge.
    </p>
  </div>
</section>

<!---------Campus-------->

<section class="campus">
  <h1>Our Campus</h1>
  <p>Our campus provides a peaceful and academically enriching environment, featuring modern classrooms,  labs, and green surroundings.
It fosters both learning and personal growth for all students</p>
 <div class="row">
  <div class="campus-col">
    <img src="images/com_campus.jpg">
    <div class="layer">
      <h3>Computer Science</h3>
    </div>
  </div>
  <div class="campus-col">
    <img src="images/Economics_campus.jpg">
    <div class="layer">
      <h3>Economics</h3>
    </div>
  </div>
    <div class="campus-col">
    <img src="images/college_campus.jpg">
    <div class="layer">
      <h3>COLLEGE</h3>
    </div>
  </div>
 </div>
</section>

   <!---------Facilities--------> 
   <section class="facilities">
     <h1>Our Facilities</h1>
     <p>GDCKKK provides modern facilities including a well-stocked library, spacious playground, hygienic cafeteria, and fully equipped science and computer labs.
These amenities ensure a balanced academic and co-curricular experience for students.
</p>
<div class="row">
  <div class="facilities-col">
    <img src="images/library.jpg">
    <h3>GDCKKK Library</h3>
    <p>Our college library offers a rich collection of books, journals, and digital resources to support students' academic needs.
It provides a quiet and comfortable environment ideal for focused study and research.
</p>
  </div>  
   <div class="facilities-col">
    <img src="images/Cafeteria.jpg">
    <h3>GDCKKK Cafeteria</h3>
    <p>The GDCKKK cafeteria offers clean, affordable, and nutritious meals in a friendly atmosphere.
It's a popular spot for students to relax, socialize, and recharge between classes.
</p>
</div>
<div class="facilities-col">
    <img src="images/computer_lab.jpg">
    <h3>GDCKKK Computer Lab</h3>
    <p>GDCKKK’s computer lab is equipped with modern systems and internet access for hands-on learning.
It supports students in developing essential IT and research skills.
</p>
  </div>
</div>
   </section>

<!---------Testimonials-------->

<section class="testimonials">
  <h1>What Our Students Say</h1>
  <p>
    Our students share their inspiring experiences and success stories from their time at GDCKKK.
    Their feedback reflects the supportive environment, quality education, and memorable campus life we strive to provide.
  </p>

  <div class="row">
    <div class="testimonial-col">
      <img src="images/user2.jpg" alt="Ahsan Ali">
      <div>
      <p>
        Studying at GDCKKK has been a life-changing experience for me. The supportive teachers, modern facilities, and friendly environment have helped me grow both academically and personally. I'm proud to be a part of this college.
      </p>
      <h3>Ahsan Ali</h3>
     <i class="fa-solid fa-star"></i>
<i class="fa-solid fa-star"></i>
<i class="fa-solid fa-star"></i>
<i class="fa-solid fa-star"></i>
<i class="fa-regular fa-star"></i> <!-- outlined star -->


      </div>
    </div>

    <div class="testimonial-col">
      <img src="images/user1.jpg" alt="Saba Malik">
      <div>
      <p>
        GDCKKK provided me with the guidance and resources I needed to discover my strengths. The computer lab, library, and engaging classroom sessions made learning enjoyable and meaningful. I truly feel prepared for my future.
      </p>
      <h3>Saba Malik</h3>
       <i class="fa-solid fa-star"></i>
<i class="fa-solid fa-star"></i>
<i class="fa-solid fa-star"></i>
<i class="fa-solid fa-star"></i>
<i class="fa-solid fa-star-half-stroke"></i>

      </div>
    </div>
  </div>
</section>


<!--------Call To Action-------->


 <section class="cta">
  <h1>Enroll For Our Various Online Courses <br> Anywhere From Global</h1>
  <a href="contact.php" class="hero-btn">CONTACT US</a>
</section>

<?php include('footer.php');?>

    <!---------javaScript for Menu-------->
    <script>
  var navLinks = document.getElementById('navLinks');
 

  function showMenu() {
    navLinks.style.right="0";
  }
  function hideMenu() {
    navLinks.style.right="-200px";
  }

  closeBtn.addEventListener('click', function () {
    navLinks.classList.remove('show');
  });
</script>


</body>
</html>