<?php 
$jsonData = '{
   "email": "carlos@gmail.com",
   "password": "carlos1",
   "user_id": "dfgfdsgdg5454dfgdf54gd4f5g4df5g4e88888",
   "typeuser_id": "2",
   "name": "Carlos Arellano",
   "first_name": "Carlos",
   "last_name": "Arellano"
}';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>AJAX (Axios)</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
	<!--<script src="js/jquery.min.js"></script>-->
	<script
			  src="https://code.jquery.com/jquery-3.4.1.js"
			  integrity="sha256-WpOohJOqMqqyKL9FccASB9O0KwACQJpFTUBLTYOVvVU="
			  crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.19.0/axios.js"></script>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
	<script>
	$(document).ready(function(){
		$("#buttonSend").click(function(){
			//alert("");
			var datos={email:'david91chm@gmail.com', doctor_name:'David', doctor_specialty:'Informatica'};
			$.post('http://localhost/burtonexpress/api/users/create', {datos:datos}, function(resp){
				console.log(resp);
			});
		});
		$("#buttonSendAxios").click(function(){
			//alert("");
			var data={
				"username":"ad12",
				"password":"Ads123",
				"email":"add16@gmail.com",
				"typeuser_id":2,
				"providerId":"password",
				"phone":null,
				"picture":null,
				"address":null,
				"city":null,
				"gender":null,
				"birth_date":"1990-03-14",
				"name":"David Chavez",
				"first_name":"David",
				"last_name":"Chavez",
				"user_id":"dfsw5d4w8efd"
			};
			var headers = {
				"Content-Type": "application/x-www-form-urlencoded",
				//'Content-Type': 'application/json',
				//"Content-Type": "multipart/form-data",
				//"Access-Control-Allow-Origin": "*"
			};
			var url = $("#textUrl").val();
			var textData = $("#dataJson").val();
			var jsonData = JSON.parse(textData);
			//var formattedJson = JSON.stringify(jsonData, null, '\t');
			console.log(jsonData);
			if(url!=""){
				var method = $("#sendMethod").val();
				if(method=="POST"){
					axios.post(url, {model:jsonData}, { headers: headers})
					.then(function (response) {
						$("#response").html(response.data);
					   console.log("Recibido axios Insert: ", response.data);
					})
					.catch(function (error) {
					   console.log(error);
					});
				}
				else if(method=="PUT"){
					axios.put(url, {model:jsonData}, { headers: headers})
					.then(function (response) {
						$("#response").html(response.data);
						console.log("Method put Update: ", response.data);
					})
					.catch(function (error) {
					   console.log(error);
					});
				}
				else if(method=="DELETE"){
					axios.delete(url, {model:data}, { headers: headers})
					.then(function (response) {
						$("#response").html(response.data);
						console.log("Recibido axios delete: ", response.data);
					})
					.catch(function (error) {
					   console.log(error);
					});
				}
				else if(method=="GET"){
					axios.get(url, {model:data}, { headers: headers})
					.then(function (response) {
						$("#response").html(getText(response.data));
						console.log("Recibido axios Insert: ", response.data);
					})
					.catch(function (error) {
					   console.log("Respuesta: "+error.response);
					}).finally(function () {
					   //console.log("Respuesta: "+response);
						// always executed
					});
				}
				else{
					alert("No se puede procesar method "+method);
				}
			}
			else{
				$("#textUrl").focus();
			}
			
			/*axios.post('https://burtonexpress.conectica.bo/api/users/create', {model:data}, {
               headers: {
                  'Content-Type': 'application/x-www-form-urlencoded',
				  'Access-Control-Allow-Origin': '*'
               }
            })
            // axios.get('https://randomuser.me/api/?results=50')
            .then(function (response) {
               console.log("Recibido axios Insert: ", response.data);
            })
            .catch(function (error) {
               console.log(error);
            });*/
		});
	});
	function getText(data){
		var data1 = "------------";
		try {
			//data1 = JSON.parse(data);
			data1 = JSON.stringify(data);
		 } catch (e) { /* Ignore */ }
		 return data1;
	}

	</script>
</head>
<body>

<div class="container">
	<!--<input type="button" value="Enviar" id="buttonSend"/>-->
	<br><br>
	<div class="row">
		<div class="col-md-2">
			<select id="sendMethod" style="padding:8px;">
				<option value="GET">GET</option>
				<option value="POST">POST</option>
				<option value="PUT">PUT</option>
				<option value="DELETE">DELETE</option>
			</select>
		</div>
		<div class="col-md-8">
			<input type="text" value="" id="textUrl" placeholder="https://ejemplo.com/burtonexpress/api/users" style="padding:7px; width:100%;"/>		<br><br>
		</div>
		<div class="col-md-2">
			<input type="button" value="EnviarAxios" id="buttonSendAxios" class="btn btn-primary"/>		<br><br>
		</div>
	</div>
	<div class="row">
		<div class="col-md-6">
			<textarea id="dataJson" placeholder='model:{"name":"David", "email":"david91chm@gmail"}' rows="8" style="width:100%;"><?= $jsonData ?></textarea>
		</div>
		<div class="col-md-6">
			<pre id="response"></pre>
		</div>
	</div>
	<p>https://localhost/burtonexpress/api/...?access-token=ecbfff6aa4d4e551ca6fca9822d9e0f5</p>
	<div class="row">
		<div class="col-md-6">
	<pre>
<?= $jsonData ?>
	</pre>
		</div>
	</div>
</div>

</body>
</html>
