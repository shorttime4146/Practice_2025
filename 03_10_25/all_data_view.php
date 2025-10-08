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

    $data="select * from registration_form";
    $view=$conn->query($data);
?>

<table border="1">
    <thead>
        <tr align="center">
            <td width="50px">Id</td>
            <td width="250px">First Name</td>
            <td width="250px">Last Name</td>
            <td width="200px">Email</td>
            <td width="150px">Password</td>
            <td width="150px">Contact</td>
            <td width="150px">Gender Id</td>
            <td width="200px" colspan="2">Action</td>
        </tr>
    </thead>
    <tbody>
        <?php 
            while($row=$view->fetch_assoc()){
        ?>
        <tr>
            <td width="50px"><?php echo $row['id']; ?></td>
            <td width="250px"><?php echo $row['first_name']; ?></td>
            <td width="250px"><?php echo $row['last_name']; ?></td>
            <td width="200px"><?php echo $row['email']; ?></td>
            <td width="150px"><?php echo $row['password']; ?></td>
            <td width="150px"><?php echo $row['contact']; ?></td>
            <td width="150px"><?php echo $row['gender_id']; ?></td>
            <td width="100px">
                <a href="update_form.php?id=<?php echo $row['id']; ?>">Update</a>
            </td>
            <td width="100px100px">
                <a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
            </td>            
        </tr>
        <?php
            }
        ?>
    </tbody>
</table>