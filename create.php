<?php

$con = mysqli_connect("localhost", "root", "", "olx") or die("Database not connected: " . mysqli_connect_error());


$con->select_db("olx") or die("database 'olx' not selected: " . $con->error);

$create_user = "create table if not exists user (
    user_id int primary key auto_increment,
    name varchar(100) not null,
    email varchar(100) unique,
    city varchar(100) not null,
    postal_code varchar(20) not null,
    street varchar(50) not null
);";
$create_user_phone = "create table if not exists user_phone (
    phone_id int primary key auto_increment,
    user_id int,
    phone_number varchar(20),
    foreign key (user_id) references user(user_id) on delete cascade on update cascade
);";
$category = "create table if not exists category (
    category_id int primary key auto_increment,
    name varchar(100) not null
);";
$ad = "create table if not exists ad (
    ad_id int primary key auto_increment,
    user_id int,
    category_id int null,
    title varchar(50) not null,
    description text not null,
    price decimal(10, 2) not null,
    posted_date datetime,
    foreign key (user_id) references user(user_id) on delete cascade on update cascade,
    foreign key (category_id) references category(category_id) on delete set null on update cascade
);";
$message = "create table if not exists message (
    message_id int primary key auto_increment,
    ad_id int,
    user_id int,
    content text not null,
    send_date datetime,
    foreign key (ad_id) references ad(ad_id) on delete cascade on update cascade,
    foreign key (user_id) references user(user_id) on delete cascade on update cascade
);";


$arr = ["$create_user", "$create_user_phone", "$category", "$ad", "$message"];
foreach ($arr as $query) {
    if ($con->query($query) === true) {
        // echo "<script>alert('Table created successfully');</script>";
    } else {
        die("error creating table: " . $con->error);
    }
}

$check_category = "select * from category where name = 'general'";
$check_result = $con->query($check_category);

if ($check_result->num_rows == 0) {
    $insert_category = "insert into category (name) values ('general')";
    if ($con->query($insert_category) === true) {
        // echo "<script>alert('initial category general inserted');</script>";
    } else {
        die("error inserting 'general' category: " . $con->error);
    }
}


$con->close();

?>
