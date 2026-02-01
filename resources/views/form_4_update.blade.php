<style>
body {font-family: Arial, Helvetica, sans-serif;}
form {border: 3px solid #f1f1f1;}

input[type=text], input[type=password] {
  width: 100%;
  padding: 12px 20px;
  margin: 8px 0;
  display: inline-block;
  border: 1px solid #ccc;
  box-sizing: border-box;
}
a:link{
    text-decoration: none;
    color: beige;
}

button {
  background-color: #04AA6D;
  color: white;
  padding: 14px 20px;
  margin: 8px 0;
  border: none;
  cursor: pointer;
  width: 100%;
}

button:hover {
  opacity: 0.8;
}

.cancelbtn {
  width: auto;
  padding: 10px 18px;
  background-color: #f44336;
}

.imgcontainer {
  text-align: center;
  margin: 24px 0 12px 0;
}

img.avatar {
  width: 40%;
  border-radius: 50%;
}

.container {
  padding: 16px;
}

span.psw {
  float: right;
  padding-top: 16px;
}

/* Change styles for span and cancel button on extra small screens */
@media screen and (max-width: 300px) {
  span.psw {
     display: block;
     float: none;
  }
  .cancelbtn {
     width: 100%;
  }
}
</style>
<div class="content">
<h2 style="text-align:center;">Change or Update Student</h2>

<form action="" method="POST">
    @csrf
  <div class="container">

  <label for="email"><b>Candidate number</b></label>
    <input type="text" placeholder="Candidate_no" value="{{$user->candidate_no}}" name="candidate_no" required>

    <label for="name"><b>Sex</b></label>
    <input type="text" placeholder="Sex" value="{{$user->sex}}" name="sex" required>

    <label for="email"><b>Average</b></label>
    <input type="text" placeholder="Average" value="{{$user->average}}" name="average" required>

    <label for="name"><b>Physics</b></label>
    <input type="text" placeholder="Physics" value="{{$user->physics}}" name="physics" required>
    <label for="name"><b>Chemistry</b></label>
    <input type="text" placeholder="Chemistry" value="{{$user->chemistry}}" name="chemistry" required>

    <label for="email"><b>Biology</b></label>
    <input type="text" placeholder="Biology" value="{{$user->biology}}" name="biology" required>

    <label for="name"><b>Geography</b></label>
    <input type="text" placeholder="Geography" value="{{$user->geography}}" name="geography" required>
    <label for="name"><b>Mathematics</b></label>
    <input type="text" placeholder="Maths" value="{{$user->mathematics}}" name="mathematics" required>

    <label for="email"><b>History</b></label>
    <input type="text" placeholder="History" value="{{$user->history}}" name="history" required>

    <label for="name"><b>English</b></label>
    <input type="text" placeholder="english" value="{{$user->english}}" name="english" required>
    <label for="email"><b>Kiswahili</b></label>
    <input type="text" placeholder="Kiswahili" value="{{$user->swahili}}" name="swahili" required>

    <label for="name"><b>Civics</b></label>
    <input type="text" placeholder="Civics" value="{{$user->civics}}" name="civics" required>

    <button type="submit">Update</button>

</form>
</div>
