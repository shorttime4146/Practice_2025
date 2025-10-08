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

    $id=$_GET['id'];
    $sql="select * from registration_form where id=$id";
    $update=$conn->query($sql);
    $data=$update->fetch_assoc();
?>

<!DOCTYPE html>
    <head></head>
    <body>
        <form action="update.php" method="post">
            <input type="hidden" name="update_id" value="<?php echo $data['id']; ?>">
            First Name:</br>
                <input type="taxt" name="first_name" value="<?php echo $data['first_name']; ?>"></br>
            Last Name:</br>
                <input type="taxt" name="last_name" value="<?php echo $data['last_name']; ?>"></br>
            Email:</br>
                <input type="email" name="email" value="<?php echo $data['email']; ?>"></br>
            Password:</br>
                <input type="password" name="password" value="<?php echo $data['password']; ?>"></br>
            Contact:</br>
                <input type="number" name="contact" value="<?php echo $data['contact']; ?>"></br>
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