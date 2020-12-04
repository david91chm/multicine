<!DOCTYPE html>
<html lang="en">
<head>
  <title>HOLIDAY</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
	<!--<script src="js/jquery.min.js"></script>-->
	<script
			  src="https://code.jquery.com/jquery-3.4.1.js"
			  integrity="sha256-WpOohJOqMqqyKL9FccASB9O0KwACQJpFTUBLTYOVvVU="
			  crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.19.0/axios.js"></script>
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
			var model={
				"username":"ad12",
				"password":"Ads123",
				"email":"add16@gmail.com",
				"typeuser_id":2,
				"uid":"dfdfg4354fgd54dffg546546",
				"providerId":"password",
				"phone":null,
				"picture":null,
				"address":null,
				"city":null,
				"gender":null,
				"birth_date":"1990-03-14",
				"name":"David Chavez",
				"first_name":"David",
				"last_name":"Chavez"
			};
			/*axios.post('http://192.168.100.177/burtonexpress/api/users/create', {model:model}, {
               headers: {
                  'Content-Type': 'application/x-www-form-urlencoded'
               }
            })
            // axios.get('https://randomuser.me/api/?results=50')
            .then(function (response) {
               console.log("Recibido desde axios: ", response.data.email[0]);
            })
            .catch(function (error) {
               console.log(error);
            });*/
			axios.post('http://192.168.100.177/burtonexpress/api/users/', {
               headers: {
                  'Content-Type': 'application/x-www-form-urlencoded'
               }
            })
            .then(function (response) {
               console.log("Recibido desde axios: ", response.data);
            })
            .catch(function (error) {
               console.log(error);
            });
			
			var model={"email":"user.system24@gmail.com", "password":"$system.24"};
			axios.post('http://192.168.100.177/burtonexpress/api/users/login', {model:model}, {
               headers: {
                  'Content-Type': 'application/x-www-form-urlencoded'
               }
            })
            .then(function (response) {
               console.log("Recibido desde axios: ", response.data);
            })
            .catch(function (error) {
               console.log(error);
            });
		});
	});

	</script>
</head>
<body>

<div class="container">
  <div class="row">
	<div class="col s12 center-align holiday-btn">
		<!--a class="n_button waves-effect waves-light btn-large">Button</a-->
		<br/>
		<input type="button" value="Enviar" id="buttonSend"/>		<br><br>
<input type="button" value="EnviarAxios" id="buttonSendAxios"/>		<br><br>
    </div>
  </div>
</div>

</body>
</html>
