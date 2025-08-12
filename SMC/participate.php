<?php
session_start();
include('dbconnection.php');

// Checking if customer is logged in
if (!isset($_SESSION['CustomerUserID'])) {
    echo "<script>alert('Please log in to participate in the campaign.');</script>";
    echo "<script>window.location.href='login.php';</script>";
}

$campaign_id = $_REQUEST['campaign_id'];

// Fetching campaign details
$SelectQuery = "SELECT * FROM Campaign WHERE CampaignID = $campaign_id";
$ResultQuery = mysqli_query($conn, $SelectQuery);

// Checking if the campaign ID is valid
if (!$ResultQuery || mysqli_num_rows($ResultQuery) == 0) {
    echo "<script>alert('Please select a campaign first.');</script>";
    echo "<script>window.location.href='information.php#Customer_Campaign';</script>";
    exit; 
}

$row = mysqli_fetch_assoc($ResultQuery);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customerID = $_SESSION['CustomerUserID'];
    $qty = $_POST['ParticipateQty'];
    $totalAmount = $qty * $row['CampFees'];
    $paymentType = $_POST['paymentType'];

    $insert_Query = mysqli_query($conn, "INSERT INTO Participate (
                                CustomerID, CampaignID,
                                ParticipateQty, ApplyDate,
                                TotalAmount, PaymentType) 
                                VALUES (
                                '$customerID', '$campaign_id',
                                $qty, CURDATE(), $totalAmount, '$paymentType')
                            ");

    if (!$insert_Query) {
        echo '<script>window.alert("Error submitting the form. Please try again later.");</script>';
        echo '<script>window.alert("error: ' . mysqli_error($conn) . '");</script>';
    } else {
        echo '<script>window.alert("Form has been submitted successfully.SMC will let you know if your participation have been approved");</script>';
        echo "<script>window.location.href='information.php#Customer_Campaign';</script>";

    }
}
?>

<?php
include('Cus_header.php');
?>

<!-- Google translate code -->
<div id="google_translate_element"></div>
<script type="text/javascript">
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({ pageLanguage: 'en' }, 'google_translate_element');
    }
</script>

<script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

<!-- HTML code -->
<section class="Customer_participate">
    <h2>Participation Form</h2>

    <div class="Customer_participate-container">
        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>"
         method="post" enctype="multipart/form-data">

            <input type="hidden" name="campaign_id" value="<?php echo $campaign_id; ?>">

            <span id="quantityError"></span><br>

            <p class="Participate_Price">
            Price Per Person: $ <?php echo $row['CampFees'] ;?>
            </p>

            <p id="totalPrice" class="Participate_Price">
            Total Price: $
            </p>

            <input type="number" 
            name="ParticipateQty" id="ParticipateQty" 
            min="1" max="5" 
            placeholder="Participate Quantity" 
            required>
            <br>
            
            <fieldset>
			  <legend>Payment Type</legend>
				<input id=cash name=paymentType type=radio value="Cash" required>
				<label for=cash>Cash</label>
				<input id=visa name=paymentType type=radio value="VISA" required>
				<label for=visa>VISA</label>
				<input id=mastercard name=paymentType type=radio value="Mastercard" required>
				<label for=mastercard>Mastercard</label>
				</fieldset>

            <input type="submit" value="Submit" name="Submit"><br>
            <input type="reset" value="Clear"><br>
        </form>
    </div>
</section>

<!-- JavaScript to check quantity and display total price -->
<script>
    document.getElementById("ParticipateQty").addEventListener("input", function() {
        var quantity = parseInt(this.value);
        var quantityError = document.getElementById("quantityError");
        var pricePerPerson = <?php echo $row['CampFees']; ?>;
        var totalPriceDisplay = document.getElementById("totalPrice");

        if (isNaN(quantity) || quantity < 1 || quantity > 5) {
            quantityError.textContent = "Quantity must be between 1 and 5.";
            totalPriceDisplay.textContent = "Total Price: $";

        } else {
            quantityError.textContent = "";
            var totalPrice = quantity * pricePerPerson;
            totalPriceDisplay.textContent = "Total Price: $" + totalPrice.toFixed(2);
        }
    });
</script>

<?php
$pageName = "Information";
include('Cus_footer.php');
?>
