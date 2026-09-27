<?php
  include('./config/db.php');

  $order = $conn->query("SELECT COUNT(id) AS totalOrders FROM orders");
  $tOrders = $order->fetch_assoc();

  $user = $conn->query("SELECT COUNT(id) AS totalUsers FROM users");
  $tUsers = $user->fetch_assoc();
?>
<main>
<!-- ══════════ HERO ══════════ -->
<section id="home">
  <video autoplay muted loop playsinline id="bg-video">
    <source src="./assets/video/main.mp4" type="video/mp4">
  </video>
  <div class="hero-inner">
    <div class="hero-left">
      <div class="hero-tag"><span class="dot"></span> Available for Freelance Work</div>
      <h1 class="hero-name">
        Md Arafat<br><span>Hossain</span>
      </h1>
      <p class="hero-roles">
        <strong>Digital Marketer</strong> &amp; <strong>Frontend Web Developer</strong>
      </p>
      <p class="hero-desc">
        I build fast, scalable web experiences and drive growth through data-driven digital marketing. From pixel-perfect interfaces to performance campaigns — I do both.
      </p>
      <div class="hero-btns">
        <a href="#projects" class="btn-lg primary"><i class="fa fa-bolt"></i> View Projects</a>
        <a href="./contact.php" class="btn-lg ghost"><i class="fa fa-paper-plane"></i> Hire Me</a>
      </div>
      <div class="hero-stats">
        <div><div class="stat-num">4+</div><div class="stat-label">Years Experience</div></div>
        <div><div class="stat-num"><?= $tOrders['totalOrders'] . "+" ?></div><div class="stat-label">Projects Done</div></div>
        <div><div class="stat-num"><?= $tUsers['totalUsers'] . "+" ?></div><div class="stat-label">Happy Clients</div></div>
      </div>
    </div>
    <div class="hero-visual">
      <div class="avatar-ring">
        <div class="avatar-inner">
          <span class="avatar-initials">AH</span>
        </div>
      </div>
      <div class="float-badge top-left"><i class="fa fa-code"></i> &nbsp;Full-Stack Developer</div>
      <div class="float-badge bottom-right"><i class="fa fa-chart-line"></i> &nbsp;Growth Marketer</div>
    </div>
  </div>
</section>
