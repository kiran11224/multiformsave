<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Step-2</title>
</head>
<body>
    <div>

    <h4>STEP 2</h4>
    <br>
    <div>
        @if (session('success'))
        <p style="color: green">{{ session('success') }}</p>   
        @endif
</div>

    @if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error) 
                <li style="color: red">
                    {{ $error }}
                </li>  
        @endforeach   
    </ul> 
    @endif

    <form action="{{ route('form2') }}" method="POST">
            @csrf
        <input type="text" name="country" id="country" value="{{ old('country') }}" placeholder="Enter Your country">
        <br><br>
         <input type="text" name="subject" id="subject" value="{{ old('subject') }}" placeholder="Enter Your subject">
        
         
        <br><br>

        <button type="submit">Save</button>
        <a href="{{ route('step3') }}">Next</a>
        </form>
        <br>
       

    </div>
</body>
</html>