<?php

if(strlen($_SERVER["QUERY_STRING"]) > 2 && strpos($_SERVER["QUERY_STRING"], '=') === false)
{
header("Location: https://rothkamm.com/album?".$_SERVER["QUERY_STRING"]);
exit();
}


//header('Content-Type: text/html; charset=iso-8859');
date_default_timezone_set('America/Los_Angeles');

include __DIR__ . '/../dbcon.php';

$albums = $mysqli->query("
SELECT  * from Album where active = 1  
ORDER by RIGHT(Composed,4) DESC, Released DESC, RIGHT(Composed,4) DESC
");

$mysqli->close();
?>

<HTML>

<HEAD>
<TITLE><?php echo mysqli_num_rows($albums)." albums with ROTHKAMM 1982-".Date("Y") ?> 
</TITLE>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<?php include("favicon.php"); ?>

<LINK HREF="css.css" REL="stylesheet" TYPE="text/css">
<STYLE>
DIV#Layer1 > TABLE { table-layout: fixed; width: 100%; max-width: 860px; }
DIV#Layer1 > TABLE TD { width: 33.33%; max-width: 280px; overflow: hidden; }
.albumLink { display: block; width: 100%; max-width: 100%; margin: 0; padding: 0; line-height: 1.0; overflow: hidden; }
.albumName { display: block; max-width: 100%; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-size: 12px; line-height: 1.05; margin: 0; padding: 6px 0 1px 0; }
.albumYear { display: block; margin: 0; padding: 0 0 1px 0; line-height: 1.0; font-size: 10px; }
@media (max-width: 640px) { .albumName { white-space: normal; } .albumLink { min-height: 69px; } }
</STYLE></HEAD>

<BODY >

<?php include("navbar.php"); ?>

<DIV id="Layer1" >
<TABLE  
BORDER="0" 
ALIGN="center" 
CELLPADDING="0" 
CELLSPACING="5"  
BGCOLOR="FFFFFF"
>

<?php 

$x=0; 
mysqli_data_seek($albums,0);

while($row = $albums->fetch_assoc()) 
{

$x += 1;
// every 3rd column a new row 
if(($x-1) % 3 == 0) echo "<TR>";

$URLArtist= URLencode($row["Artist"]);
$URLAlbum = str_replace(' ', '-', trim($row["Name"]));
//$URLAlbum = str_replace($URLAlbum,'%20','-');

//$AlbumImage = "pictures/albumcover/small/".$URLArtist."-".$URLAlbum.".jpg"; 
// $AlbumImage = "pictures/albumcover/small/".$row["Artist"]."-".$row["Name"].".jpg"; 
$Artist = str_replace(' ','-',$row["Artist"]);   
$Name   = str_replace(' ','-',$row["Name"]);
$AlbumImage = "pictures/albumcover/small/".$Artist."-".$Name.".jpg"; 
?>
<TD 
WIDTH="280"
ALIGN='CENTER' 
VALIGN='TOP'
><A HREF='/
<?php 
echo
$URLAlbum.
"'><IMG CLASS='pic' SRC='"
.$AlbumImage.
"' BORDER='0' TITLE='"
. $row["Artist"] . 
" "
. $row["Name"] .
" "
. $row["NameExt"] . 
//" "
//. $row["Composed"] . 
//" "
//. $row["Released"] . 
"'></A>"; 

// -----------------------------------------------------------------------------
/* 
Make array from space seperated substrings and 
loop through it with numbered index and
break and x array element. 
This is another implementation of array_slice()
*/
$Array_Name = explode(" ",$row["Name"]);
$Short_Name = '';
foreach ($Array_Name as $key => $val) 
{
$Short_Name .= "$val ";
if($key == 2) break;
}
// -----------------------------------------------------------------------------

$URLAlbum = str_replace(' ', '-', trim($row["Name"]));

echo 
"<span CLASS='styleTiny'><A CLASS='albumLink' 
HREF='/".$URLAlbum. "'>"
. "<SPAN CLASS='albumName'>" . htmlspecialchars(strtoupper(trim($row["Name"]))) . "</SPAN>" .
//. $Short_Name .
"<SPAN CLASS='albumYear'>("
. $row["Composed"] . 
// ") ("
// . date_format(date_create($row["Released"]),"Y") .
")</SPAN></A></span></TD>"; 

if(($x-1) % 3 == 2) echo "</TR>";

}

?>
</TABLE>
</DIV>

<SCRIPT>
function fitAlbumNames() {
  var nodes = document.querySelectorAll('.albumName');
  for (var i = 0; i < nodes.length; i++) {
    var el = nodes[i];
    var size = 12;
    el.style.fontSize = size + 'px';
    while (el.scrollWidth > el.clientWidth && size > 8) {
      size -= 0.5;
      el.style.fontSize = size + 'px';
    }
  }
}
window.addEventListener('load', fitAlbumNames);
window.addEventListener('resize', fitAlbumNames);
</SCRIPT>

</BODY>
</HTML>
