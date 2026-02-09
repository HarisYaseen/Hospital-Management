<script>
$(function(){

  function loadPatients(){
    $.get('api/patients.php', function(data){
      let list = JSON.parse(data);
      $('#stat-patients').text(list.length);
    });
  }

  function loadStaff(){
    $.get('api/staff.php', function(data){
      let list = JSON.parse(data);
      $('#stat-staff').text(list.length);
      $('#stat-doctors').text(list.filter(x=>x.role=='doctor').length);
    });
  }

  function loadPharmacy(){
    $.get('api/pharmacy.php', function(data){
      let list = JSON.parse(data);
      $('#stat-appointments').text(list.length);
    });
  }

  loadPatients();
  loadStaff();
  loadPharmacy();

});
</script>
