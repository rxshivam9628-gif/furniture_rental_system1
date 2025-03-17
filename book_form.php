<?php
session_start();

include('connection.php');
if (isset($_POST['send'])) 
{

     
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $address = $_POST['address'];
        
        $modelno = $_POST['model'];
        $howmany = $_POST['q'];
        $deliverydate = $_POST['arrivals'];
       
        for($e=0;$e<strlen($name);$e++)
        {
            if($name[$e]>="0" && $name[$e]<="9")
            {
               
                echo '<script>
                alert("Invalid Name Format. Do not use numbers");
                window.location.href = "rentform.php";
                </script>';
                exit();
                

            }
        }
        if(strlen($phone)!=10)
        {
           
            echo '<script>
                alert("Invalid Phone Number");
                window.location.href = "rentform.php";
                </script>';
                exit();
        }
       
        
        $sql = "INSERT INTO mybooking (name, email, phone, address, modelno, quantity, delivery) 
                VALUES ('$name', '$email', '$phone', '$address', '$modelno', '$howmany', '$deliverydate')";
    
        
        if ($conn->query($sql) === TRUE) {
            echo "Booking successful!";
                   
            $update_sql = "UPDATE product_list
            SET quantity = quantity - $howmany
            WHERE model_no = $modelno";
            if (mysqli_query($conn, $update_sql)) {
                echo "Product quantity updated successfully!";
            } else {
                echo "Error updating product quantity: " . mysqli_error($conn);
            }

            $update_cost_sql = "
                   UPDATE mybooking
                   JOIN product_list ON mybooking.modelno = product_list.model_no
                     SET mybooking.cost = mybooking.quantity * product_list.price
";

// Execute the query
if (mysqli_query($conn, $update_cost_sql)) {
    echo "Cost column updated successfully!";
} else {
    echo "Error updating cost: " . mysqli_error($conn);
}

        } else {
          
            echo "Error: " . $sql . "<br>" . $conn->error;
        }


    }

    header("Location: home.php");
    
  



    
    



?>