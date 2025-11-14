<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 5a Q1</title>
    <style>
        td {
            border:2px solid black;
            padding:5px;
        }
    </style>
</head>
<body>
    <?php 
        $name = "Muhammad Zahin Harith Bin Zulkifli";
        $matricnumber = "CI230141";
        $course = "Degree in Computer Science (Information Security)";
        $yearofstudy = 3;
        $address = "Universiti Tun Hussein Onn Malaysia (UTHM)";
    ?>

    <table>
        <tr>
            <td>Name</td>
            <td><?php echo "$name"; ?></td> 
        </tr>
        <tr>
            <td>Matric number</td>
            <td><?php echo "$matricnumber"; ?></td> 
        </tr>
        <tr>
            <td>Course</td>
            <td><?php echo "$course"; ?></td> 
        </tr>
        <tr>
            <td>Year of study</td>
            <td><?php echo "$yearofstudy"; ?></td> 
        </tr>
        <tr>
            <td>Address</td>
            <td><?php echo "$address"; ?></td> 
        </tr>
    </table>
    
</body>
</html>
