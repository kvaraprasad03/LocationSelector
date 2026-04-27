<!DOCTYPE html>
<html>
<head>
<title>Location Selector</title>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
body { font-family: Arial; background:#eef2f7; }

.card{
    width:550px;
    margin:50px auto;
    background:white;
    padding:30px;
    border-radius:12px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

h2{text-align:center;margin-bottom:20px;}

.row{display:flex;gap:10px;margin-top:12px;}

select,input{
    flex:1;
    padding:10px;
    border:1px solid #ccc;
    border-radius:6px;
}

.small-btn{
    padding:10px;
    background:#28a745;
    color:white;
    border:none;
    border-radius:6px;
    cursor:pointer;
}

.small-btn:hover{background:#218838;}

.save-btn{
    margin-top:15px;
    width:100%;
    padding:12px;
    background:#007bff;
    color:white;
    border:none;
    border-radius:6px;
}

.output{
    margin-top:20px;
    background:#f8f9fa;
    padding:15px;
    border-radius:6px;
}
</style>
</head>
<body>

<div class="card">
<h2>Select Location</h2>

<!-- Country -->
<div class="row">
<select id="country">
<option value="">Select Country</option>
<?php foreach($countries as $c): ?>
<option value="<?= $c->country_id ?>"><?= $c->country ?></option>
<?php endforeach; ?>
</select>
</div>

<!-- State -->
<div class="row">
    <select id="state">
        <option value="">Select State</option>
    </select>
    <button type="button" class="small-btn" id="addStateBtn">+add State</button>
</div>

<!-- City -->
<div class="row">
    <select id="city">
        <option value="">Select City</option>
    </select>
    <button type="button" class="small-btn" id="addCityBtn">+add City</button>
</div>

<button class="save-btn" id="saveBtn">Save</button>

<div class="output" id="result"></div>

</div>

<script>
$(function(){

$('#country').change(function(){
    var id=$(this).val();
    $('#state').html('<option>Loading...</option>');
    $.post("<?= base_url('get-states')?>",{country_id:id},function(data){
        var states=JSON.parse(data);
        var html='<option value="">Select State</option>';
        $.each(states,function(i,s){
            html+='<option value="'+s.state_id+'">'+s.state+'</option>';
        });
        $('#state').html(html);
        $('#city').html('<option value="">Select City</option>');
    });
});

$('#state').change(function(){
    var id=$(this).val();
    $('#city').html('<option>Loading...</option>');
    $.post("<?= base_url('get-cities')?>",{state_id:id},function(data){
        var cities=JSON.parse(data);
        var html='<option value="">Select City</option>';
        $.each(cities,function(i,c){
            html+='<option value="'+c.city_id+'">'+c.city+'</option>';
        });
        $('#city').html(html);
    });
});

$('#addStateBtn').click(function(){
    var state=prompt("Enter State Name:");
    var country_id=$('#country').val();

    if(!country_id){
        alert("Please select country first");
        return;
    }

    if(state){
        $.post("<?= base_url('add-state')?>",
        {state:state,country_id:country_id},
        function(res){
            var r=JSON.parse(res);
            alert(r.status=='exists'?'State already exists':'State Added');
            $('#country').trigger('change');
        });
    }
});

$('#addCityBtn').click(function(){
    var city=prompt("Enter City Name:");
    var state_id=$('#state').val();

    if(!state_id){
        alert("Please select state first");
        return;
    }

    if(city){
        $.post("<?= base_url('add-city')?>",
        {city:city,state_id:state_id},
        function(res){
            var r=JSON.parse(res);
            alert(r.status=='exists'?'City already exists':'City Added');
            $('#state').trigger('change');
        });
    }
});

$('#saveBtn').click(function(){
    var country=$('#country option:selected').text();
    var state=$('#state option:selected').text();
    var city=$('#city option:selected').text();

    if(!$('#country').val() || !$('#state').val() || !$('#city').val()){
        alert("Please select all fields");
        return;
    }

    $('#result').html(
        "<b>Saved Location:</b><br>"+
        "Country: "+country+"<br>"+
        "State: "+state+"<br>"+
        "City: "+city
    );
});

});
</script>

</body>
</html>


<!DOCTYPE html>
<html>
<head>
<title>Location Selector</title>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
/* 1. Root variables for easy color management */
:root {
    --primary: #4361ee;
    --primary-hover: #3a56d4;
    --success: rgb(13, 164, 46);
    --success-hover: rgb(13, 164, 46);
    --bg-body: #f8fafc;
    --text-main: #334155;
    --text-muted: #64748b;
    --border: #e2e8f0;
    --radius: 10px;
}

body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    background: var(--bg-body);
    color: var(--text-main);
    line-height: 1.5;
    margin: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

.card {
    width: 100%;
    max-width: 500px;
    background: #ffffff;
    padding: 40px;
    border-radius: 16px;
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

h2 {
    text-align: center;
    margin-top: 0;
    margin-bottom: 24px;
    font-weight: 700;
    color: #1e293b;
    letter-spacing: -0.5px;
}

.row {
    display: flex;
    gap: 12px;
    margin-top: 16px;
    align-items: center;
}

/* 2. Enhanced Inputs & Selects */
select, input {
    flex: 1;
    padding: 12px 16px;
    border: 2px solid var(--border);
    border-radius: var(--radius);
    font-size: 14px;
    color: var(--text-main);
    background-color: #fff;
    transition: all 0.2s ease;
    outline: none;
}

select:focus, input:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.1);
}

/* 3. Button Refinements */
button {
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    border: none;
    border-radius: var(--radius);
}

.small-btn {
    padding: 12px 20px;
    background: var(--success);
    color: white;
    font-size: 13px;
    white-space: nowrap;
}

.small-btn:hover {
    background: var(--success-hover);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(6, 214, 160, 0.3);
}

.save-btn {
    margin-top: 24px;
    width: 100%;
    padding: 14px;
    background: var(--primary);
    color: white;
    font-size: 16px;
}

.save-btn:hover {
    background: var(--primary-hover);
    transform: translateY(-1px);
    box-shadow: 0 10px 15px -3px rgba(26, 63, 227, 0.3);
}

.save-btn:active, .small-btn:active {
    transform: translateY(0);
}

/* 4. Output area styling */
.output {
    margin-top: 24px;
    background: #f1f5f9;
    padding: 20px;
    border-radius: var(--radius);
    border-left: 4px solid var(--primary);
    font-size: 14px;
    color: var(--text-muted);
}
</style>
</head>
<body>

<div class="card">
<h2>Select Location</h2>

<!-- Country -->
<div class="row">
<select id="country">
<option value="">Select Country</option>
<?php foreach($countries as $c): ?>
<option value="<?= $c->country_id ?>"><?= $c->country ?></option>
<?php endforeach; ?>
</select>
</div>

<!-- State -->
<div class="row">
    <select id="state">
        <option value="">Select State</option>
    </select>
    <button type="button" class="small-btn" id="addStateBtn">+add State</button>
</div>

<!-- City -->
<div class="row">
    <select id="city">
        <option value="">Select City</option>
    </select>
    <button type="button" class="small-btn" id="addCityBtn">+add City</button>
</div>

<button class="save-btn" id="saveBtn">Save</button>

<div class="output" id="result"></div>

</div>

<script>
$(function(){

$('#country').change(function(){
    var id=$(this).val();
    $('#state').html('<option>Loading...</option>');
    $.post("<?= base_url('get-states')?>",{country_id:id},function(data){
        var states=JSON.parse(data);
        var html='<option value="">Select State</option>';
        $.each(states,function(i,s){
            html+='<option value="'+s.state_id+'">'+s.state+'</option>';
        });
        $('#state').html(html);
        $('#city').html('<option value="">Select City</option>');
    });
});

$('#state').change(function(){
    var id=$(this).val();
    $('#city').html('<option>Loading...</option>');
    $.post("<?= base_url('get-cities')?>",{state_id:id},function(data){
        var cities=JSON.parse(data);
        var html='<option value="">Select City</option>';
        $.each(cities,function(i,c){
            html+='<option value="'+c.city_id+'">'+c.city+'</option>';
        });
        $('#city').html(html);
    });
});

$('#addStateBtn').click(function(){
    var state=prompt("Enter State Name:");
    var country_id=$('#country').val();

    if(!country_id){
        alert("Please select country first");
        return;
    }

    if(state){
        $.post("<?= base_url('add-state')?>",
        {state:state,country_id:country_id},
        function(res){
            var r=JSON.parse(res);
            alert(r.status=='exists'?'State already exists':'State Added');
            $('#country').trigger('change');
        });
    }
});

$('#addCityBtn').click(function(){
    var city=prompt("Enter City Name:");
    var state_id=$('#state').val();

    if(!state_id){
        alert("Please select state first");
        return;
    }

    if(city){
        $.post("<?= base_url('add-city')?>",
        {city:city,state_id:state_id},
        function(res){
            var r=JSON.parse(res);
            alert(r.status=='exists'?'City already exists':'City Added');
            $('#state').trigger('change');
        });
    }
});

$('#saveBtn').click(function(){
    var country=$('#country option:selected').text();
    var state=$('#state option:selected').text();
    var city=$('#city option:selected').text();

    if(!$('#country').val() || !$('#state').val() || !$('#city').val()){
        alert("Please select all fields");
        return;
    }

    $('#result').html(
        "<b>Saved Location:</b><br>"+
        "Country: "+country+"<br>"+
        "State: "+state+"<br>"+
        "City: "+city
    );
});

});
</script>

</body>
</html>
