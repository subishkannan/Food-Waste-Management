<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Keep your existing head content -->
    <title>Donate Food - Food Donate</title>
    <style>
        .donation-form {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
        }
        input, select, textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        button {
            background-color: #06C167;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        #response-message {
            margin-top: 15px;
            padding: 10px;
            border-radius: 4px;
            display: none;
        }
    </style>
</head>
<body>
    <!-- Keep your existing header -->
    
    <div class="donation-form">
        <h2>Donate Food</h2>
        <form id="donateForm">
            <div class="form-group">
                <label for="food_type">Food Type</label>
                <input type="text" id="food_type" name="food_type" required>
            </div>
            
            <div class="form-group">
                <label for="quantity">Quantity</label>
                <input type="text" id="quantity" name="quantity" required>
            </div>
            
            <div class="form-group">
                <label for="pickup_address">Pickup Address</label>
                <textarea id="pickup_address" name="pickup_address" required></textarea>
            </div>
            
            <div class="form-group">
                <label for="preferred_time">Preferred Pickup Time</label>
                <input type="text" id="preferred_time" name="preferred_time" placeholder="e.g., 2pm-4pm tomorrow">
            </div>
            
            <button type="submit">Submit Donation</button>
        </form>
        
        <div id="response-message"></div>
    </div>
    
    <script>
        document.getElementById('donateForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('api/donate.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                const responseDiv = document.getElementById('response-message');
                responseDiv.style.display = 'block';
                
                if (data.status === 'success') {
                    responseDiv.style.backgroundColor = '#d4edda';
                    responseDiv.style.color = '#155724';
                    responseDiv.textContent = data.message;
                    document.getElementById('donateForm').reset();
                } else {
                    responseDiv.style.backgroundColor = '#f8d7da';
                    responseDiv.style.color = '#721c24';
                    responseDiv.textContent = data.message;
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        });
    </script>
    
    <!-- Keep your existing footer -->
</body>
</html>