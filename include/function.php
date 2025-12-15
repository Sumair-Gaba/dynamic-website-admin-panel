<?php  


function read($table_name, $fields)
{
	global $connection;
	global $read_query;
	$read_query="SELECT $fields FROM $table_name";
	$read_query=mysqli_query($connection, $read_query);
	return $read_query;
	
}
function read_where($table_name, $fields, $where)
{
	global $connection;
	global $read_query;
	$read_query="SELECT $fields FROM $table_name WHERE $where";
	   // echo $read_query;
    // exit();
	$read_query=mysqli_query($connection, $read_query);

	return $read_query;
	
}
function read_where_order($table_name, $fields, $where, $orderby)
{
	global $connection;
	global $read_query;
	$read_query="SELECT $fields FROM $table_name WHERE $where ORDER BY $orderby" ;
	//echo $read_query;
	$read_query=mysqli_query($connection, $read_query);
	return $read_query;
}


function read_orderby($table_name, $fields, $orderby)
{
	global $connection;
	global $read_query;
	$read_query="SELECT $fields FROM $table_name ORDER BY $orderby";
// 	echo $read_query;
// 	exit();
	$read_query=mysqli_query($connection, $read_query);
	return $read_query;
	
}
function delete_where($table_name, $where)
{
	global $connection;
	global $delete_query;
	$delete_query="DELETE FROM $table_name WHERE $where";
	$delete_query=mysqli_query($connection, $delete_query);
	return $delete_query;
}

function delete($table_name)
{
	global $connection;
	global $delete_query;
	$delete_query="DELETE FROM $table_name";
	$delete_query=mysqli_query($connection, $delete_query);
	return $delete_query;
}

function insert($table_name, $fields, $values)
{
	global $connection;
	global $insert_query;
	$insert_query="INSERT INTO $table_name $fields VALUES $values";
	// 	echo $insert_query;
	// exit();

	$insert_query=mysqli_query($connection, $insert_query);
	return $insert_query;
}
function update($table_name, $fieldsAndValues, $where)
{
	global $connection;
	global $update_query;
	$update_query="UPDATE $table_name SET $fieldsAndValues WHERE $where";
		// echo $insert_query;
	// exit;
	$update_query=mysqli_query($connection, $update_query);
	return $update_query;
	
}
function countRec_where($table_name, $where)
{
	global $connection;
	global $count_query;
	$count_query="SELECT count(*) as total from $table_name WHERE  $where";
// 	echo $count_query;
// 	exit();
	$count_query=mysqli_query($connection, $count_query);
	return $count_query;
	
}
function countRec($table_name)
{
	global $connection;
	global $count_query;
	$count_query="SELECT count(*) as total from $table_name";
	$count_query=mysqli_query($connection, $count_query);
	return $count_query;
	
}

function maxRec($table_name, $field)
{
	global $connection;
	global $count_query;
	$maxRec_query="SELECT MAX($field) as total FROM $table_name";
	$maxRec_query=mysqli_query($connection, $maxRec_query);
	return $maxRec_query;
	
}


function  email($to, $subject, $message, $headers)
{
	mail($to, $subject, $message, $headers);
}

function isMobile() {
    return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);
}


?>