<?php
    $server="localhost";
    $user="root";
    $pass="";
    $database='registration_03_10_25';
    $conn=new mysqli($server,$user,$pass,$database);

    if($conn->connect_error){
        die("Connection Failed.".$conn->connect_error);
    }else{
        //echo"Connection Successful.";
    }
?>

<!DOCTYPE html>
    <head></head>
    <body>
        <form action="insert.php" method="post">
            First Name:</br>
                <input type="taxt" name="first_name" value=""></br>
            Last Name:</br>
                <input type="taxt" name="last_name" value=""></br>
            Email:</br>
                <input type="email" name="email" value=""></br>
            Password:</br>
                <input type="password" name="password" value=""></br>
            Contact:</br>
                <input type="number" name="contact" value=""></br>
            Gender:</br>
            <?php
				$data="select id,name from gender"; 
				$gen_data=$conn->query($data); 			 
			?>
			<select name="gender_id">
				<option value="0">Select Gender</option>
				<?php
					while($row=$gen_data->fetch_assoc()){					 
				?>
				<option value="<?php echo $row['id']; ?>"> <?php echo $row['name']; ?></option>
				<?php
					}
				?>
			</select></br></br>
            <input type="submit">
        </form>
    </body>
</html>