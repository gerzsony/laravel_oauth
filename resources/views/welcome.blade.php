<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Api Commander</title>
<script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.6.9/angular.min.js"></script>
        <style>
body {
  background: #efefef;
  text-align: center;
}

.card {
    text-align: left;
  background: #fff;
  border-radius: 2px;
  display: inline-block;
  margin: 1rem;
  position: relative;
  width: 80%;
}
.card-1 {
  box-shadow: 0 1px 3px rgba(0,0,0,0.12), 0 1px 2px rgba(0,0,0,0.24);
  transition: all 0.3s cubic-bezier(.25,.8,.25,1);
  #width: 20em;
}

.card-1:hover {
  box-shadow: 0 14px 28px rgba(0,0,0,0.25), 0 10px 10px rgba(0,0,0,0.22);
}
        </style>
    </head>
    <body ng-app="myApp" ng-controller="myCtrl">

<script>
var app = angular.module('myApp', [], function($interpolateProvider) {
        $interpolateProvider.startSymbol('<%');
        $interpolateProvider.endSymbol('%>');
    });



app.controller('myCtrl', function($scope, $http) {
  $scope.oa_username = 'rherman@example.org'; 
  $scope.oa_password = 'secret'; 


  $scope.gettoken = function( data = undefined) {

        tokendata = {
           'client_id': 2,
           'client_secret': 'rymTvGO1bcmciiwva9Mh2I66tzfVYamaJpVBgFvX',
           'grant_type': 'password',
           'username': $scope.oa_username,
           'password': $scope.oa_password,
           'scope': '*'
       }
        $http({
            method : 'POST',
            url : '/oauth/token',
            data : tokendata ,
            headers: {'Content-Type': 'application/json'}
        }).then(function mySuccess(response) {
            $scope.responsebox = response.data;
            $scope.access_token = response.data.access_token; //json_decode((string) response);

            }, function myError(response) {
                $scope.responsebox = response;
        });

    }

  $scope.getbox = function(method, url, data = undefined) {

      if (data != undefined){
          data = JSON.stringify(data); 
          //alert(data);
      }


        $http({
            method : method,
            url : url,
            data : data ,
            headers: {
                'Content-Type': 'application/json',
                'Authorization': 'Bearer ' + $scope.access_token
            }
        }).then(function mySuccess(response) {
            $scope.responsebox = response.data;
            }, function myError(response) {
            $scope.responsebox = response; //response.statusText;
        });
    }

    $scope.getjsondata = function(){
        return {
            'name' : $scope.st_name,
            'phone' : $scope.st_phone,
            'address' : $scope.st_address,
            'profession' : $scope.st_career,
            'career' :  $scope.st_career,
        };
    }

    $scope.getcoursedata = function(){
        
        return {
            'title' : $scope.cou_title,
            'description' : $scope.cou_description,
            'value' : $scope.cou_value,
            'teacher_id' : $scope.idnumber
            
        };
       alert('coursedata');
    }



});


</script>

<div> 


<div class="card card-1">
    <input type="text" value="1" ng-model="idnumber" ng-trim="false" placeholder="id">
    <input type="button" value="Show Course(s)" ng-click="getbox('GET', '/courses/' + idnumber )"/>
    <input type="button" value="Show Student(s)" ng-click="getbox('GET', '/students/' + idnumber )"/>
    <input type="button" value="Show Teacher(s)" ng-click="getbox('GET', '/teachers/' + idnumber )"/>
    <input type="button" value="Show Course (id) Sudents" ng-click="getbox('GET', '/courses/' + idnumber + '/students' )"/>
    <input type="button" value="Show Teacher(id) courses" ng-click="getbox('GET', '/teachers/' + idnumber + '/courses' )"/>
 
&nbsp;&nbsp;

    <input type="button" value="Delete Student" ng-click="getbox('DELETE', '/students/' + idnumber )"/>
    <input type="button" value="Delete Teacher" ng-click="getbox('DELETE', '/teachers/' + idnumber )"/>

</div>

<div class="card card-1">
    <input type="text" value="" name ="name" placeholder="name" ng-model="st_name">
    <input type="text" value="" name = "phone" placeholder="phone"  ng-model="st_phone">
    <input type="text" value="" name = "address" placeholder="address"  ng-model="st_address">
    <input type="text" value="" name = "career" placeholder="career/profession"  ng-model="st_career">

    <input type="button" value="Create Student" ng-click="getbox('POST', '/students', getjsondata() )"/>
    <input type="button" value="Update Student" ng-click="getbox('PUT', '/students/'+ idnumber, getjsondata() )"/>

    &nbsp;&nbsp;

    <input type="button" value="Create Teacher" ng-click="getbox('POST', '/teachers', getjsondata() )"/>
    <input type="button" value="Update Teacher" ng-click="getbox('PUT', '/teachers/'+ idnumber, getjsondata() )"/>
</div>

<div class="card card-1">
    <input type="text" value="" ng-model="idnumber" ng-trim="false" placeholder="course id">
    <input type="text" value="" ng-model="idnumber2" ng-trim="false" placeholder="student / teacher id">

    <input type="button" value="Assign user to course" ng-click="getbox('POST', '/courses/' + idnumber + '/students/'  + idnumber2 )"/>
    <input type="button" value="Delete user from course" ng-click="getbox('DELETE', '/courses/' + idnumber + '/students/'  + idnumber2 )"/>
    
    <input type="button" value="Delete Teacher Course" ng-click="getbox('DELETE', '/teachers/' + idnumber2 + '/courses/'  + idnumber )"/>
   
</div>


<div class="card card-1">
    <input type="text" value="" ng-model="idnumber" ng-trim="false" placeholder="teacher id">
    <input type="text" value="" ng-model="cou_title" ng-trim="false" placeholder="title">
    <input type="text" value="" ng-model="cou_description" ng-trim="false" placeholder="description">
    <input type="text" value="" ng-model="cou_value" ng-trim="false" placeholder="value">
    <input type="text" value="" ng-model="idnumber2" ng-trim="false" placeholder="course id">


    <input type="button" value="Create course" ng-click="getbox('POST', '/teachers/' + idnumber + '/courses/', getcoursedata() )"/>
    <input type="button" value="Update course" ng-click="getbox('PATCH', '/teachers/' + idnumber + '/courses/' + idnumber2, getcoursedata() )"/>
</div>

<div class="card card-1">

    <input type="text" ng-model="oa_username" placeholder="oa username">
    <input type="text" ng-model="oa_password" placeholder="oa password">


    <input type="button" value="Oauth get remote token" ng-click="gettoken()"/>
    <input type="text" value="" ng-model="access_token" ng-trim="false" placeholder="access token">
</div>

<div class="card">
<pre><% responsebox | json %></pre>
</div>
    </body>
</html>
