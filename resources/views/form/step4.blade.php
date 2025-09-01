<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Step-4</title>
</head>
<body>
    <div>

    <h4>STEP 4</h4>
    <br>
    <div>
        @if (session('success'))
        <p style="color: green">{{ session('success') }}</p>   
        @endif


         @if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error) 
                <li style="color: red">
                    {{ $error }}
                </li>  
        @endforeach   
    </ul> 
    @endif
</div>
   
Name:{{ session('name') }}
<br>
city:{{ session('city') }}
<br>
country:{{ session('country') }}
<br>
age:{{ session('age') }}
<br>
subject:{{ session('subject') }}
<br>
pincode:{{ session('pincode') }}
<br>
number:{{ session('number') }}


<form action="{{ route('form4') }}" method="POST">
@csrf
    <button type="submit">Submit</button>

</form>

    </div>
</body>
</html>