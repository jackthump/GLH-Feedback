<?php
// Producers listing page showing partner growers and farms.
include 'templates/header.php'; ?>

<h1 class="index-title">Producers</h1>

<link rel="stylesheet" href="producers.css">

<div class="producers-carousel-wrapper">
    <div class="carousel-arrow left-arrow">&#10094;</div>

    <div class="producers-carousel" id="producersCarousel">
        <div class="producer-card">
            <img src="static-images/producer1.jpg" class="producer-img" alt="producers1">
            <div class="producer-text">
                Greenfield Farm produces seasonal vegetables using sustainable methods and hosts regular community events.
            </div>
        </div>

        <div class="producer-card">
            <img src="static-images/producer2.jpg" class="producer-img" alt="producers2">
            <div class="producer-text">
                Willowbrook Dairy specialises in organic milk and cheese, focusing on high welfare and traditional farming.
            </div>
        </div>

        <div class="producer-card">
            <img src="static-images/producer3.jpg" class="producer-img" alt="producers3">
            <div class="producer-text">
                Orchard Rise grows apples, pears and soft fruits, offering pick your own days throughout the summer.
            </div>
        </div>

        <div class="producer-card">
            <img src="static-images/producer4.jpg" class="producer-img" alt="producers4">
            <div class="producer-text">
                Fenland Grains supplies heritage wheat and flour, milling everything on site using renewable energy.
            </div>
        </div>

        <div class="producer-card">
            <img src="static-images/producer5.jpg" class="producer-img" alt="producers5">
            <div class="producer-text">
                Meadowview Eggs provides free range eggs from hens raised on open pasture with natural feed.
            </div>
        </div>

        <div class="producer-card">
            <img src="static-images/producer6.jpg" class="producer-img" alt="producers6">
            <div class="producer-text">
                Riverside Honey produces raw honey and beeswax products, supporting local pollination projects.
            </div>
        </div>

        <div class="producer-card">
            <img src="static-images/producer7.jpg" class="producer-img" alt="producers7">
            <div class="producer-text">
                Hilltop Lamb raises grass fed sheep with a focus on regenerative grazing and soil health.
            </div>
        </div>

        <div class="producer-card">
            <img src="static-images/producer8.jpg" class="producer-img" alt="producers8">
            <div class="producer-text">
                Brookside Herbs grows culinary and medicinal herbs, offering workshops and seasonal herb boxes.
            </div>
        </div>
    </div>

    <div class="carousel-arrow right-arrow">&#10095;</div>
</div>

<div class="join-producers">
    <div class="join-producers-inner">
        <h2>Join the Cooperative</h2>
        <p>
            Greenfield Local Hub welcomes new producers who share our commitment to sustainable, community-focused food.
            If you are a local farmer or food producer and would like to join the cooperative, you can sign up at our main store. 
            Membership involves contributing to our shared values, maintaining transparency in your methods
            and working collaboratively with fellow producers.
        </p>
        <p>
            To begin the process, visit the main store at Greenfield Farm and ask us at the counter. From there we can get you set up with a producers account to access this site. 
        </p>
    </div>
</div>


<script src="producers.js"></script>

<?php include 'templates/footer.php'; ?>
