<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Step-1</title>
</head>
<body>

    <h4>STEP 1</h4>

    {{-- SESSION ERROR --}}
  
        @if (session('success'))
        <p style="color: green">{{ session('success') }}</p>
        @else
        <p style="color: rgb(234, 15, 15)">{{ session('error') }}</p>
        @endif

{{-- VALIDATION ERROR --}}

        @if($errors->any())
            <ul style="color: red">
                @foreach ($errors->all() as $error)
                <li>
                    {{ $error }}
                </li> 
                @endforeach                
            </ul>
        

        @endif

    <form action="{{ route('form1') }}" method="POST">
            @csrf
        <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Enter Your Name">
        <br><br>
         <input type="text" name="city" id="city" value="{{ old('city') }}" placeholder="Enter Your City">
        <br><br>
         <input type="number" name="number" id="number" value="{{ old('number') }}" placeholder="Mobile Number">
        <br><br>

        <button type="submit">Save</button>
        <a href="{{ route('form2') }}">Next</a>
        </form>

       

    </div>
</body>
</html>