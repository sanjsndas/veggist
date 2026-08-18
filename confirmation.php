<?php

$data = implode("\n", $_POST);

$domain = $_SERVER['HTTP_HOST'];
$to = "lead@".$domain; 
$subject = "Lead";
$message = $data;
$headers = "From: sender@".$domain;

if(mail($to, $subject, $message, $headers)) {
    //echo "Письмо успешно отправлено!";
}

?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Veggistaradec : Request accepted!</title>

    <meta property="og:title" content="Veggistaradec : Request accepted!" />
    <meta property="og:image" content="logo-black.png"/>
    
    <meta property="og:description" content="Veggistaradec : Request accepted!">
    <meta name="description" content="Veggistaradec : Request accepted!">
    
    

    <link rel="shortcut icon" href="logo-black.png" type="image/x-icon" />
    <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:ital,wght@0,100..700;1,100..700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&display=swap" rel="stylesheet" /> 
    <style>
        * {
            box-sizing: border-box;
        }

        body{
          direction: ltr;
          font-family: 'Josefin Sans', sans-serif !important;
          font-size: 18px;
          margin: 0;
          padding: 0;
          line-height: 1.2;
          position: relative;
        }

        :root{
        --accent-1: #1A73E8;      
        --color-1: #1C1C1E;        
        --background-1: #F8F9FA;  
        --background-alt-1: #E2E8F0;  


        --accent-2: #8A2BE2;    
        --color-2: #3C3C4E;     
        --background-2: #EDE6F7;  
        --background-alt-2: #D7C4EE; 

                
        --accent-3: #FFD43B;   
        --color-3: #4A4A00;      
        --background-3: #FFF9E5;   
        --background-alt-3: #FCEFC1;  

                  
        --accent-4: #056e23;   
        --color-4: #2b5620;      
        --background-4: #c5f99b;   
        --background-alt-4: #ccfcc1;  

                  
        --accent-5: #ca03d8;   
        --color-5: #8a0083;      
        --background-5: #b59dad;   
        --background-alt-5: #fcc1f4;  

        --background: var(--background-1);
        --background-alt: var(--background-alt-1);
        --accent: var(--accent-1);
        --color: var(--color-1);

        --container-sx: 100%;
        --container-s: 540px;
        --container-md: 720px;
        --container-l: 960px;
        --container-xl: 1140px;
        }
        .flex-col {
          display: flex;
          flex-direction:  column;
        }

        a {
          cursor: pointer;
          text-decoration: none;
          color: unset;
        }

        img{
        display: block;
        max-width: 100%;
        max-height: 100%;
        } 
      
        ul{
        margin: 0;
        padding: 0;
      }
              
       .container {
        padding-inline: 15px;
        margin-inline: auto;
      }
      @media screen and (min-width: 576px) {
        .container {
          max-width: var(--container-s);
        }
      }
      @media screen and (min-width: 768px) {
        .container {
          max-width: var(--container-md);
        }
      }
      @media screen and (min-width: 992px) {
        .container {
          max-width: var(--container-l);
        }
      }
      @media screen and (min-width: 1200px) {
        .container {
          max-width: var(--container-xl);
        }
      }

        .link {
            text-decoration: none;
        }

        .link:hover,
        .link:focus {
            color: inherit;
            cursor: pointer;
        }
        .list {
            list-style: none;
        }
        .wrapper {
            overflow: hidden;
        }

 

.header {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    padding:  20px 39px;            
    display: flex;
    column-gap: 50px;
    justify-content: space-between;
    align-items: center;
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
    z-index: 3;
}

 
.header.scrolled {
  color: #000000;
    background-color: #fff;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.logo { 
    display: flex;
    flex-wrap: wrap;
    flex-direction: row-reverse;
    gap: 10px;
    align-items: center;
}

.logo img {
  height: 24px;
  margin: 5px;
}

.logo p { 
  font-weight: 900;
  color: var(--accent);
}


.nav-links {
  display: flex;         
  flex-wrap: wrap;
  column-gap: 26px;
}
.nav-links a {
  color: var(--accent);
}
.header.scrolled .nav-links a {
  color: #000000;
}
.navbar {
  display: flex;
  align-items: center;
  gap: 23px;
}

.nav-link {
  list-style: none;    
  text-decoration: none;
  color: #333;
  font-size: 20px;
  transition: color 0.3s;
}

.nav-link:hover {
    color: var(--accent);
}

.nav-link.active {
    color: var(--accent);
}

.menu-toggle {
  display: none;
}


.nav-icon{
  width: 35px;
  height: 30px;
  margin: 10px 10px;
  position: relative;
  cursor: pointer;  
}
.nav-icon span{
  background-color: var(--accent);
  position: absolute;
  border-radius: 2px;
  transition: .3s cubic-bezier(.8, .5, .2, 1.4);
  width:100%;
  height: 4px;
  transition-duration: 500ms
}
.nav-icon span:nth-child(1){
  top:0px;
  left: 0px;
}
.nav-icon span:nth-child(2){
  top:13px;
  left: 0px;
  opacity:1;
}
.nav-icon span:nth-child(3){
  bottom:0px;
  left: 0px;
}

.nav-icon.active span:nth-child(1){
  transform: rotate(45deg);
  top: 13px;
}
.nav-icon.active span:nth-child(2){
  opacity:0;
}
.nav-icon.active span:nth-child(3){
  transform: rotate(-45deg);
  top: 13px;
}


 
.call-button {
    max-width: 200px;
    background-color: var(--background);
    color: var(--accent);
    border: none;
    border-radius: 50px;
    padding: 14px 25px;
    font-size: 17px;
    cursor: pointer;
    text-align: center;
    transition: background-color 0.3s;
}

.call-button:hover {
    background-color:var(--color);
}

@media (max-width: 768px) {
  .header {
      padding: 15px 20px;
  }  
  .nav {
      display: none; 
  }
  .nav-links {
    display: block;
  }
  .nav-link{
    margin-bottom: 20px;
  }
  .hero-content {
      margin-left: 20px;
      padding-top: 60px;
  }  
  .hero-title {
      font-size: 36px;
  }
  .logo {
    font-size: 18px;
  }
  .menu-toggle {
      display: block;
      order: 2;
      color:  var(--accent); 
      z-index: 9999;               
  }
  .menu-toggle:hover {
  color:var(--accent)87;
  }
  .nav.active {
    display: block;
    position: fixed;
    top: 0;
    right: 0;
    width: 100vw;
    height: 50vh;
    background-color: #fff;
    z-index: 9;
    display: flex;
    flex-direction: column;
    justify-content: center;
    text-align: center;
  }
  .call-button{              
    padding: 6px 12px;
    font-size: 14px;
    order: 1;
  }
}
 
  .hero {   
    min-height: 100vh;
    display: flex;
    position: relative;
    padding: 68px;
    align-items: center; 
    background-image: url('media/hero-bg-rjJ0.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
} 
.hero-overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0, 0, 0, 0.2);  
}
    .parallax-js {
      position: relative;
      min-height: 100vh;
      background-size: cover;
      background-attachment: scroll;
      background-position: center;
      display: flex;
      align-items: center;
      justify-content: center;
     
}


    .hero-content {
      color: #fff;
      position: relative;
      z-index: 1;
      margin-left: 0; 
      display: flex;
      justify-content: flex-start;
      align-items: center;
      min-height: 100vh;     
    }  

    .content-wrapper {
      text-align: left; 
      max-width: 600px; 
      padding-left: 40px; 
}

    .hero h1 {
      margin: 0;
      font-size: 35px;
      font-weight: 600;
      line-height: 1.2; 
    }

    .hero p {
      color: #fff;
      margin-bottom: 26px;      
      font-size: 20px;  
}

    .hero a {
      width: auto;
}
    .animate-on-scroll {
      opacity: 0;
      transform: translateY(100px);
      transition: all 0.6s ease-out;
}

.animate-on-scroll.visible {
  opacity: 1;
  transform: translateY(0);
}
 
    @media (max-width: 768px) {
        .hero{
          padding: 26px;
        }  
        .content-wrapper {
          max-width: 400px;
          padding: 0;
        }      
        .hero h1 {
            font-size: 25px;
        }

        .hero p {
            font-size: 17px;
        }        
    }

    @media (max-width: 480px) {
        .hero h1 {
            font-size: 20px;
        }

        .hero p {
            font-size: 14px;
        }
    }


 

.services-section {
    padding: 57px 0;
    text-align: center;
    color: #333;
}

.services-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 15px;
}

.services-subtitle {
    color: var(--accent);
    font-size: 17px;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 15px;
}

.services-title {
    font-size: 25px;
    font-weight: 600;
    color: #1a1a2e;
    max-width: 600px;
    margin: 0 auto 57px;
    line-height: 1.3;
}

.services-row {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 30px;
}

.service-item {
    flex: 1;
    min-width: 300px;
    max-width: 350px;
    text-align: center;
    padding: 20px;
    position: relative;
}

.service-icon {
    height: 80px;
    margin-bottom: 20px;
    position: relative;
}
        

.icon-circles {
    position: relative;
}

.icon-circles::before {
    content: "";
    position: absolute;
    width: 45px;
    height: 45px;
    background-color: var(--background-alt);
    border-radius: 50%;
    left: 50%;
    top: 50%;
    transform: translate(-70%, -90%);
    z-index: 1;
}

.icon-circles::after {
    content: "";
    position: absolute;
    width: 60px;
    height: 60px;
    background-color: var(--background);
    border-radius: 50%;
    left: 50%;
    top: 50%;
    transform: translate(-30%, -50%);
}

.icon-check {
    position: relative;
}

.icon-check::before {
    content: "";
    position: absolute;
    width: 8px;
    height: 65px;
    border-radius: 5px;
    background-color: var(--background-alt);
    left: 50%;
    top: 50%;
    transform: translate(11px, -57%) rotate(45deg);
    z-index: 1;
}

.icon-check::after {
    content: "";
    position: absolute;
    width: 32px;
    height: 8px;
    border-radius: 5px;
    background-color: var(--background);
    left: 50%;
    top: 50%;
    transform: translate(-90%, 50%) rotate(45deg);
}

.icon-squares {
    position: relative;
}

.icon-squares::before {
    content: "";
    position: absolute;
    width: 40px;
    height: 40px;
    background-color: var(--background-alt);
    left: 50%;
    top: 50%;
    transform: translate(-70%, -70%);
    z-index: 1;
}

.icon-squares::after {
    content: "";
    position: absolute;
    width: 40px;
    height: 40px;
    background-color: var(--background);
    left: 50%;
    top: 50%;
    transform: translate(-30%, -30%);
}

.service-text {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 15px;
    color: #1a1a2e;
}        
   
.service-item::before {
    content: "";
    position: absolute;
    width: 6px;
    height: 6px;
    background-color: #1a1a2e;
    border-radius: 50%;
    top: 40px;
}

.service-item:nth-child(1)::before {
    right: 216px;
    top: 48px;
}

.service-item:nth-child(2)::before {
    left: 160px;
    top: -16px;
}

.service-item:nth-child(3)::before {
    left: 206px;
    top: 50px;
}
        

@media (max-width: 889px) {
    .services-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px 20px;
    }
    
    .service-item {
        min-width: unset;
    }
    
    .service-item:nth-child(3) {
        grid-column: span 2;
        max-width: 350px;
        margin: 0 auto;
    }  
    
}

@media (max-width: 600px) {
    .services-row {
        grid-template-columns: 1fr;
        justify-items: center;
    }
    
    .service-item:nth-child(3) {
        grid-column: span 1;
    }
    
    .services-title {      
      font-size: 20px;
    }
}


.main-article-section {  
    background-color: var(--background);
    color: var(--accent);
    padding: 57px 0;
}

.main-artical-container {    
    margin: 0 auto;    
    padding: 57px;
}

.artical-content {   
    display: flex;
    flex-direction: column;
    flex-grow: 1;
}
.main-article-title {
    font-size: 44px;
    font-weight: 600;
    margin-bottom: 30px;
    justify-self: right; 
}
.main-item {
    display: flex;
    gap: 2.5rem;
    align-items: flex-start;    
    flex-direction: row;
    margin-bottom: 3rem;
}

.main-artical-image {
    flex: 0 0 40%;
    max-width: 40%;   
    box-shadow: 0 0 100px rgba(255, 255, 255, 0.2);
}

.main-artical-image img {
    width: 100%;
    height: auto;
    display: block;
    transition: transform 0.5s ease;
    margin-bottom:10px;
}

.artical-description {
    color:var(--color);
    font-size: 19px;
    line-height: 1.8;
    margin-bottom: 1.5rem;
}
.artical-description li {
  margin: 0 30px;
}

.artical-price {
    display: inline-block;        
    padding: 15px 30px;
    background-color: var(--color);
    color: #fff;
    text-align: center;
    text-decoration: none;
    border-radius: 50px;
    font-weight: 600;
    border: none;    
    transition: background-color 0.3s;
}

.artical-description-wrap {
  overflow: hidden; 
}

.float-image {
  float: right;
  width: 40%;
  margin: 0 0 20px 20px;
  shape-outside: margin-box; 
}

 

@media (max-width: 991px) {
  .main-article-section {
      padding: 0px;
  }
  .main-item {
      gap: 2rem;
  }
  .main-artical-container {
      padding: 48px 26px;
  }
}

@media (max-width: 768px) {    
  .main-item {
    flex-direction: column;
}
  .float-image{
    float: none;
    width: 100%;
    margin: auto;
}
  .main-artical-image {      
    max-width: 100%;      
}
  .artical-content {
    padding: 0;
  }
}

@media (max-width: 576px) {
  .main-article-title {
    font-size: 28px; 
  }
  .artical-description {
    font-size: 13px;
  }
}


 

.stats-section {
  background-color:var(--background-alt);
  text-align: center;
  color: var(--color);
}
.stats-section-bg {
  padding: 57px 0;
  background-image: url( media/fade-nd3Ja0.png);
  background-position: center;
  background-repeat: no-repeat;
  background-size: cover;
}
.stats-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 15px;
}

.stats-heading {
  color: var(--accent); 
  font-size: 30px;
  font-weight: 600;
  margin-bottom: 57px; 
     
}

.stats-row {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 20px;
}

.stats-item {
    flex: 1;
    min-width: 200px;
    position: relative;
    padding: 0 20px;
}

.stats-item:not(:last-child)::after {
    content: "•";
    position: absolute;
    right: -10px;
    top: 20px;
    font-size: 24px;
    color: var(--color);
}

.stats-number {
    font-size: 72px;
    font-weight: 700;
    margin-bottom: 10px;
}

.stats-text {
    font-size: 18px;
    opacity: 0.9;
}

@media (max-width: 889px) {
    .stats-row {
        display: grid;
        grid-template-columns: 1fr 1fr; 
        grid-template-rows: auto auto; 
        gap: 40px 20px; 
    }
    
    .stats-item {
        min-width: unset;
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
  
    .stats-item:not(:last-child)::after {
        content: none;
    }
}

@media (max-width: 480px) {
    .stats-row {
        grid-template-columns: 1fr; 
        gap: 30px;
    }
    
    .stats-number {
        font-size: 60px;
    }
    
    .stats-heading {
        font-size: 28px;
        margin-bottom: 40px;
    }
}

 
.about-section {
  display: grid;
  grid-template-columns: repeat(2, 1fr);          
  overflow: hidden;
}
.about-section .parallax-js {
  min-height: 100%;
}
        
 
.about-content {
  padding: 83px 57px;
  display: flex;
  flex-direction: column;            
}

.about-subtitle {
  color:var(--accent);
  font-size: 17px;
  text-transform: uppercase;
  letter-spacing: 1px;
  margin-bottom: 20px;
}

.about-text {
  font-size: 18px;
  color: #555;            
}
        
 
.about-graph {
  background: linear-gradient(135deg, #f0e6ff 0%, #9747FF 100%);
  background-image: url('media/hero-bg-rjJ1.jpg');
  position: relative;
  overflow: hidden;
}

@media (max-width: 992px) {
  .about-section {
      flex-direction: column;
  }
  
  .about-content, .about-graph {
      width: 100%;
  }
  
  .about-content {
      padding: 30px;
  }
  
  .about-graph {
      height: 400px;
  }
}

@media (max-width: 786px){
  .about-section {
    grid-template-columns: repeat(1, 1fr);
  }
  .about-graph {
    display: none;
  }
}

@media (max-width: 576px) { 
  .about-content {
      padding: 40px 20px;
  }
}

 
.testimonial-section {
  padding: 57px 0;
  background-color: var(--background);
}

.testimonial-container {
  width: 100%;
  max-width: 800px;
  text-align: center;
  color: var(--color);
  padding: 20px;
  justify-self: center;
}

.testimonial-header {
  margin-bottom: 40px;
  font-size: 24px;
  letter-spacing: 1px;
  color: var(--accent);
}

.testimonial-slider {
  position: relative;
  overflow: hidden;
  height: 300px;
}

.testimonial-slide {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  opacity: 0;
  transition: opacity 0.5s ease-in-out;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  padding: 0 20px;
}

.testimonial-slide.active {
  opacity: 1;
}

.testimonial-quote {
  font-size: 28px;
  line-height: 1.4;
  margin-bottom: 40px;
}

.testimonial-author {
  font-size: 20px;
  font-weight: bold;
  margin-bottom: 5px;
}

.testimonial-dots {
  display: flex;
  justify-content: center;
  margin-top: 20px;
}

.dot {
  width: 10px;
  height: 10px;
  border-radius: 50%;
  background-color: var(--color);
  margin: 0 5px;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.dot.active {
  background-color: var(--accent);
}


 
.clients-section {
    background-color: var(--background-alt);
    padding: 57px 20px;
    text-align: center;
}

.clients-container {
    max-width: 1200px;
    margin: 0 auto;
}

.clients-subtitle {
    font-size: 17px;
    font-weight: 500;
    color: var(--accent);
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 40px;
}

.clients-logos {
    display: flex;
    justify-content: space-around;
    align-items: center;
    flex-wrap: wrap;
    gap: 30px;
}

.client-logo {
    flex: 1;
    min-width: 150px;
    max-width: 200px;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 10px;
}
 
.logo-bar121 { 
    padding: 8px 12px;
    display: inline-block;
}

.logo-bar121 span {
    background-color: white;
    color: #1a1a2e;
    padding: 0 4px;
    margin-left: 2px;
}

.logo-hunter {
    font-family: 'Times New Roman', serif;
    font-size: 24px;
    letter-spacing: 3px;
    font-weight: 400;
}

.logo-loco {
    font-family: 'Brush Script MT', cursive;
    font-size: 28px;
    font-style: italic;
}

.logo-mid {
    font-family: 'Arial', sans-serif;
    font-size: 22px;
    font-weight: 600;
}

.logo-dave { 
    font-size: 22px;
    font-weight: 700;
    letter-spacing: 1px;
}


@media (max-width: 768px) {
    .clients-logos {
        gap: 20px;
    }
    
    .client-logo {
        min-width: 120px;
    }
}

@media (max-width: 576px) {
    .clients-logos {
        flex-direction: column;
        gap: 30px;
    }
    
    .client-logo {
        min-width: 100%;
    }
}



 

.contact-section {
  background-color: #cdcdcd00;
}
.contact-section-bg {
  padding: 57px 0;
  background-image: url( media/fade-nd3Ja1.png);
  background-position: center;
  background-repeat: no-repeat;
  background-size: cover;
}
.contact-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 15px;
}

.contact-row {
  display: flex;
  flex-wrap: wrap;
  flex-direction: row-reverse;
  justify-content: space-between;
  column-gap: 130px;
}

.contact-card {
  flex: 1;
  min-width: 300px;
}

.mbr-section-title {
  color: var(--accent);
  font-size: 16px;
  text-transform: uppercase;
  font-weight: 600;
  margin-bottom: 15px;
  letter-spacing: 1px;
}

.contact-title {
  font-size: 30px;
  font-weight: 600; 
  margin-bottom: 30px;
  color: #16163f;
  
}
.contact-title div {
  flex-direction: column;
  display: flex;
  gap: 20px;
}

.mbr-text, .contact-flex {
  display: block;
  margin-bottom: 15px;
  color: #16163f;
  text-decoration: none;
  font-size: 16px;
}

a.contact-flex:hover {
  color: var(--accent);
}

.form-text-wrapper div:last-child {
  display: flex;
  gap: 15px;
  margin-top: 30px;
}

.form-wrap {
  flex: 1;
  min-width: 300px;
}

.form-wrapper {
  padding: 20px 0;
}

.contact-form {
  width: 100%;
}

input[type="tel"] ,
label:has(+ input[type="tel"]) {
  display: none;
}

.dragArea {
  display: flex;
  flex-direction: column;
  gap: 20px;
  margin-top: 50px;
}

.input-form_block-input,
.textarea-form_block-input {
  width: 100%;
  padding: 10px 0;
  border: none;
  border-bottom: 1px solid #ddd;
  outline: none;
  background: transparent;
  font-size: 16px;
  transition: border-color 0.3s;
  margin-bottom: 20px;
}

.input-form_block-input:focus,
.textarea-form_block-input:focus {
  border-bottom: 1px solid var(--color);
}

.textarea-form_block-input {
  min-height: 100px;
  resize: vertical;
}

.check-form {
  display: flex;
  align-items: flex-start;
  gap: 10px;
  font-size: 16px;
  color: #000000;
}

.check-input {
  margin-top: 3px;
}

.check-form a {
  color: var(--accent);
  text-decoration: none;
}

.check-form a:hover {
  text-decoration: underline;
}

.form-button {
  background-color: var(--accent);
  color: #fff;
  border: none;
  border-radius: 50px;
  padding: 14px 25px;
  font-size: 17px;
  cursor: pointer;
  transition: background-color 0.3s, transform 0.2s;
}

.form-button:hover {
  background-color: var(--accent);
  transform: translateY(-2px);
}

.mbr-section-btn {
  margin-top: 10px;
}

.col-12 {
  width: 100%;
  margin-bottom: 15px;
}

.col-lg-5 {
  width: 100%;
}

@media (max-width:425px){
  .testimonial-quote{
    font-size: 21px;
  }
}

@media (min-width: 576px) and (max-width: 767.98px) {
  .contact-container {
    padding: 0px 50px;
  }
}

@media (min-width: 768px) {
  .contact-container {
    padding: 0 30px;
  }
}

@media (max-width: 991px) {
  .contact-row {
    flex-direction: column;
  }
  
  .contact-card {
    width: 100%;
  }
}

 
label {
  display: block;
  margin-bottom: 5px;
  color: #16163f;
  font-size: 16px;
}

label span, .form-text-wrapper span {
  color: #8a2be2;
}

 

footer {
  background-color: var(--color); 
  padding: 23px;
}

.footer-container {
  width: 100%;
  max-width: 1200px;
  margin: 0 auto;
  color: white;  
}
.footer-menu{
  display: flex;
  flex: 2;
  flex-wrap: wrap;
  gap:  23px;
  justify-content: center;
  padding: 17px;
}

.footer-menu a{
  text-decoration: none;
  color: white;
  font-size: 19px;
  font-weight: 600;
  text-align: center;
}

.footer-menu a:hover{
  color: var(--accent); 
}


.footer-logo {
  display: flex;
  align-items: center; 
  margin-top: 30px; 
  text-align: center;
  padding: 17px;
  border-top: 1px solid rgba(255, 255, 255, 0.1);
  font-size: 14px;
  justify-content: center;
  flex-direction: column;
}

.footer-logo a {   
  text-decoration: none; 
  font-weight: 600;
}

.footer-logo img {
  width: 39px  
}

.container-pravicy {
  color: #666;
  padding: 83px;
}

.content-pravicy p {
    font-size: 18px;   
    line-height: 1.6;  
}
.content-pravicy li {
  margin-left: 20px;
    margin-bottom: 20px; 
    overflow-wrap: anywhere;
} 
.content-pravicy {
  word-break: break-all;
}

.content-pravicy a {
  overflow-wrap: anywhere;
}

@media (max-width: 991px) {
  .container-pravicy {
        padding: 43px;
       
    }
}

</style>


</head>
<body>
   
    

    
    <header class="header">
      <a href="./">
        <div class="logo">
          <img src="logo-black.png">
          <p>Veggistaradec</p>
        </div>
      </a>
      <div class="navbar">       
        <div class="icon nav-icon menu-toggle" onclick="toggleMenu()">
          <span></span>
          <span></span>
          <span></span>
        </div>
        
        <nav class="nav">
            <ul class="nav-links">
              <li class="nav-link active"><a href="./">Home</a></li>
              <li class="nav-link"><a href="./#services" >Our Services</a></li>
              <li class="nav-link"><a href="./#aboutUs">About us</a></li>             
              
            </ul> 
        </nav>
      </div>      
  </header>

 
    <section id="hero" class="hero parallax-js" data-speed="0.5">
      <div class="hero-overlay"></div>
          <div class="container hero-content">
            <div class="content-wrapper animate-on-scroll">
              <h1><b> Healthy food - energy for the whole day</b></h1>
              <p>Welcome to Veggistaradec, your trusted partner in mindful and intuitive eating coaching. Discover how to nourish your body and soul with personalized guidance that fosters a healthy relationship with food. Start your journey towards balance, wellness, and self-awareness today.</p>
              
            </div>
        </div>
    </section>
    
      


<style>
	* {
		padding: 0;
		margin: 0;
	}
	#mainWrapp-orderxy-link{
		margin: 0px;
		padding: 0px;
		font-family: 'Tenor Sans', sans-serif;
		width: 100%;
		font-size: 16px;
		padding: 348px 0px;
	}
	.bodyClass1-orderxy-link{
		background: #ffffff;
		color: #ffffff;
	}
	.bodyClass2-orderxy-link{
		background: #fff;
		color: #fff;
	}
	.bodyClass3-orderxy-link{
		background: #fff;
		color: #111;
	}
	.wrapage-block-orderxy-link{
		background-size: 100%;
		width: 100%;
	}
	.box_main-orderxy-link{
		width: 100%;
		margin: 0 auto;
		text-align: center;
		display: flex;
		justify-content: center;
		align-self: center;
		align-items: center;
	}
	.box_main-orderxy-link h2{
		font-size: 24px;
		padding: 0px 0px 25px;
	}
	.box_main-orderxy-link p{
		font-weight: 500;
		font-size: 18px;
	}
	p{
		margin-bottom: 10px;
	}
	.mainBlock-orderxy-link{
		text-align: center;
	}
	.mainBlock-orderxy-link ul{
		text-align: start;
		padding: 20px;
		display: flex;
		flex-direction: column;
		gap: 15px;
	}
	.mainBlock-orderxy-link ul>li span{
		font-weight: bold;
	}
	.mainBlock-orderxy-link{
		max-width: 939px;
		margin: 0 auto;
		padding: 40px;
		background: #7b7d008c;
		border-radius: 20px;
	}
	.mainBlock-orderxy-link .cBlock-orderxy-link{
		text-align: center;
	}

	.bodyClass3-orderxy-link .mainBlock-orderxy-link{
		background: none;
		border-top: 2px dotted #f8f5f1;
		border-bottom: 2px dotted #f8f5f1;
	}
	.bodyClass2-orderxy-link .mainBlock-orderxy-link{
		background: #272121;
		color: #fff !important;
		box-shadow: 0px 0px 20px #272121;
	}
	.bodyClass2-orderxy-link .mainBlock-orderxy-link p{
		color: #fff !important;
	}
	.bodyClass1-orderxy-link .mainBlock-orderxy-link{
		background: #243727;
		color: #ffffff;
		border-left: 1px solid #ED6363;
	}
	.bodyClass1-orderxy-link .mainBlock-orderxy-link p{
		color: #ffffff !important;
	}
	.order-orderxy-link{
		font-size: 20px !important;
	}

	  @media screen and (max-width: 639px) {
		  .box_main-orderxy-link p{
			padding: 0px 15px;
		  }
		  .box_main-orderxy-link h2{
			  padding: 0px 10px 15px;
		  }
		.mainBlock-orderxy-link{
			padding: 15px;
		}


	}
	@media screen and (max-width: 480px) {
		#mainWrapp-orderxy-link{
			height: 100%;
		}
	}
</style>
<div class="bodyClass3-orderxy-link" id="mainWrapp-orderxy-link">


	<div class="wrapage-block-orderxy-link">
		<div class="box_main-orderxy-link">
			<div class="mainBlock-orderxy-link">
				<p>We're truly grateful for your outreach and the confidence you've placed in us. Your support empowers our dedicated team to enhance the caliber of our offerings continually.</p>
<p>Remember, your insights, feedback, and suggestions are invaluable to our growth and evolution. If there's anything on your mind or if you require assistance, please feel free to reach out. Our commitment is to be readily available to assist you.</p>
<p class="cBlock-orderxy-link">With heartfelt thanks and warm wishes!</p>
			</div>
		</div>
	</div>


</div>



 
<footer>
  <div class="footer-container">
    <div class="footer-menu">
      <a href="./">Home</a>
        <a href="./#aboutus">About us</a>
        
        <a href="privacyPolicy.html">Privacy policy</a>
        <a href="terms.html">Terms & Conditions</a>
        <a href="legal-disclaimer.html">Disclaimer</a>
    </div> 
    <div class="footer-logo">
      <a class="logo" href="./">
        <img src="logo-black.png">
        Veggistaradec 
      </a>  
      &copy; 2026 
          
    </div>
  </div>
</footer>     
 

   
<script>
  const icons = document.querySelectorAll('.icon');
    icons.forEach (icon => {  
      icon.addEventListener('click', (event) => {
      icon.classList.toggle("active");
  });
    });    
    function toggleMenu() {
      const navLinks = document.querySelector('.nav');
      navLinks.classList.toggle('active');
  }


  window.addEventListener('scroll', () => {
    document.querySelectorAll('.parallax-js').forEach(section => {
      const speed = parseFloat(section.dataset.speed || 0.5);
      const offset = window.scrollY * speed;
      section.style.backgroundPositionY = `${offset}px`;
    });
  });
 
     
  window.addEventListener('scroll', function () {
    const header = document.querySelector('.header');
      if (window.scrollY > 50) { 
          header.classList.add('scrolled');
      } else {
          header.classList.remove('scrolled');
      }
  });


 const navLinks = document.querySelectorAll('.nav-link a');
  const sections = Array.from(navLinks)
    .filter(link => link.getAttribute('href').includes('#'))
    .map(link => {
      const href = link.getAttribute('href').replace('./', ''); 
      return document.querySelector(href);
    })
    .filter(Boolean); 

  function onScroll() {
    const scrollPos = window.scrollY + window.innerHeight / 2;

    let currentSection = sections.find(section => {
      return section.offsetTop <= scrollPos && (section.offsetTop + section.offsetHeight) > scrollPos;
    });
    
    navLinks.forEach(link => link.parentElement.classList.remove('active'));

    if (currentSection) {
      const activeLink = Array.from(navLinks).find(link => {
        const href = link.getAttribute('href').replace('./', '');
        return href === `#${currentSection.id}`;
      });
      if (activeLink) {
        activeLink.parentElement.classList.add('active');
      }
    }
  }

  window.addEventListener('scroll', onScroll);
  window.addEventListener('load', onScroll);


  const observers = document.querySelectorAll('.animate-on-scroll');

  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');      
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1 });

  observers.forEach(el => observer.observe(el));
</script>




</body>
</html>
