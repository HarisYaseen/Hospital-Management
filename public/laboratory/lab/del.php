<select name="year">
<option value="">-- Select Year --</option>
<script type="text/javascript"><!--
var HowManyListItems = 5; // Specify number of "year" selections.
var year = new Date().getFullYear();
for(var i = 0; i < HowManyListItems; i++)
{
   var t = i + year;
   document.write('<option value="' + t + '">' + t + '</option>');
}
//--></script>
</select>

<?php
$HowManyListItems = 5; // Specify number of "year" selections.
$year = date('Y');
for( $i=0; $i<$HowManyListItems; $i++ )
{
   $t = $i + $year;
   echo("<option value=\"$t\">$t</option>");
}
?>

<select name="year">
<option value="">-- Select Year --</option>
<?php
$HowManyListItems = 5; // Specify number of "year" selections.
$year = date('Y');
for( $i=0; $i<$HowManyListItems; $i++ )
{
   $t = $i + $year;
   echo("<option value=\"$t\">$t</option>");
}
?>
</select>