<?php
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] != true) {
    header("location: home.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking</title>
    <link rel="stylesheet" href="style1.css">

    <style>
        /* General Styles */
        body {
            font-family: Arial, sans-serif;
            background-image: url("image7.jpg");
            background-size: cover;
            background-position: center;
            transition: opacity 0.5s ease;
            opacity: 0.4; /* Initially dimmed */
        }

        /* Fade in effect */
        .fade-in {
            opacity: 1;
        }

        /* Booking Section */
        .booking {
            text-align: center;
            color: #fff;
            margin-top: 50px;
            padding: 30px;
        }

        .heading-title {
            font-size: 2.5em;
            margin-bottom: 20px;
        }

        /* Form styles */
        .book-form {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            padding: 20px;
            background-color: rgba(0, 0, 0, 0.6); /* Semi-transparent background */
            border-radius: 15px;
        }

        .inputBox {
            width: 250px;
            margin-bottom: 20px;
        }

        .inputBox span {
            font-size: 1.2em;
            margin-bottom: 5px;
            display: block;
        }

        .inputBox input,
        .inputBox select {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            font-size: 1em;
            border: 1px solid #ccc;
            background-color: #f1f1f1;
            transition: border-color 0.3s ease, background-color 0.3s ease;
        }

        .inputBox input:focus,
        .inputBox select:focus {
            border-color: #4CAF50;
            background-color: #fff;
        }

        /* Submit Button */
        .btn {
    padding: 12px 30px;
    background-color: #4CAF50;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 1.2em;
    cursor: pointer;
    transition: background-color 0.3s ease;
    margin-top: 20px; /* Pushes button to the bottom of the form */
}

.btn:hover {
    background-color: #45a049;
}

        /* Responsive design */
        @media screen and (max-width: 768px) {
            .book-form {
                flex-direction: column;
                align-items: center;
            }

            .inputBox {
                width: 100%;
            }

            .heading-title {
                font-size: 2em;
            }
        }
    </style>
</head>

<body>

    <section class="booking" id="book">
        <h1 class="heading-title">Rent your Furniture Now!</h1>
        <form action="book_form.php" method="post" class="book-form">
            <div class="flex">
                <div class="inputBox">
                    <span>name :</span>
                    <input type="text" placeholder="enter your name" name="name" class="opac1" required>
                </div>
                <div class="inputBox">
                    <span>email :</span>
                    <input type="email" placeholder="enter your email" name="email" class="opac1" required>
                </div>
                <div class="inputBox">
                    <span>phone :</span>
                    <input type="number" placeholder="enter your number" name="phone" class="opac1" required>
                </div>
                <div class="inputBox">
                    <span>address :</span>
                    <input type="text" placeholder="enter your address" name="address" class="opac1" required>
                </div>
                

                <div class="inputBox">
                    <span>Model no.</span>
                    <select name="model" class="opac1" required>
                        <option value="" disabled selected style="color:blue;">Select model</option>
                        <option value="101">101</option>
                        <option value="102">102</option>
                        <option value="103">103</option>
                        <option value="104">104</option>
                        <option value="105">105</option>
                        <option value="106">106</option>
                        <option value="107">107</option>
                        <option value="108">108</option>
                        <option value="109">109</option>
                        <option value="110">110</option>
                        <option value="111">111</option>
                        <option value="112">112</option>
                        <option value="113">113</option>
                        <option value="114">114</option>
                        <option value="115">115</option>
                        <option value="116">116</option>
                       
                    </select>
                </div>
                <div class="inputBox">
                    <span>Quantity</span>
                    <select name="q" class="opac1" required>
                        <option value="" disabled selected style="color:blue;">Select Quantity</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                        
                       
                    </select>
                </div>
                <div class="inputBox">
                    <span>Number of Days :</span>
                    <input type="number" placeholder="enter duration(in days)" name="dura" class="opac1" required>
                </div>

               
                <div class="inputBox">
                    <span>Delivery date :</span>
                    <input type="date" name="arrivals" class="opac1" required>
                </div>
                
            </div>
            <input type="submit" value="submit" class="btn opac2" name="send">
            </div>
        </form>
    </section>

    <script>
        // Once the page is fully loaded, fade in the body
        window.onload = function () {
            document.body.classList.add("fade-in");
        }
    </script>
</body>

</html>