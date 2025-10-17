<?php

function validateInput($data) { // The function validateInput ensures that all fields are filled before form submission.
    foreach ($data as $value) { //All input data in the $data array is temporarily stored to variable $value
        if (empty(trim($value))) { //The empty() checks if the input data temporarily stored in $value is empty.
            return false; //If any of the inputs is empty, the function stops and return false.
        }
    }
    return true; //If all inputs are filled, the function returns true.
}

// The function displayOutput that accepts four parameters ($firstname, $age, $gender, $quote) displays the formatted output message after form submission.
function displayOutput($firstname, $age, $gender, $quote) {
    echo "<div style='text-align: center;'>";
    echo "<h2>You are $firstname, a $age-year-old $gender.</h2>"; //Displays a short message with variables inside the $firstname, $age, and $gender parameter
    echo "<p>Your motto in life is: \"$quote\"</p>"; //Displays the quote that the user entered in the form.
    echo "</div>";
}

// When the user click the Submit button in the form.html, the browser sends the data to result.php, then execute the code inside the block.
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect input data using POST method
    $firstname = $_POST['firstname'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $quote = $_POST['quote'];

    if (validateInput([$firstname, $age, $gender, $quote])) {  // Validate input fields
        displayOutput($firstname, $age, $gender, $quote); // Display output if all fields are filled
    } else {
        // Show error message if any field is empty
        echo "<p style='color:red;'>Error: All fields are required. Please go back and fill in all fields.</p>";
    }
} else { 
    //Shows an error message if the user directly opens the result.php page without submitting an input from form.html
    echo "<p style='color:red;'>Invalid request. Please submit the form from the registration page.</p>";
}

?>
