<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University Website Design - Easy Tutorials</title>
    <link rel="stylesheet" href="style.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>
    <section class="sub-header">
<?php include('header.php');?>
    <h1> About Courses </h1>
    </section>


   <!---------courses-------->
 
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


<!---------Footer-------->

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
