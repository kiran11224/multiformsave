<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Step-3</title>
</head>
<body>
    <div>

    <h4>STEP 3</h4>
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
    <form action="{{ route('form3') }}" method="POST">
            @csrf
        <input type="number" name="pincode" id="pincode" value="{{ old('pincode') }}" placeholder="Enter Your pincode">
        <br><br>
         <input type="number" name="age" id="age" value="{{ old('age') }}" placeholder="Enter Your age">
        
         
        <br><br>

        <button type="submit">Save</button>
        <a href="{{ route('step4') }}">Next</a>
        </form>
        <br>
       

    </div>
</body>
</html>