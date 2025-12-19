<form action="/students/{{ $student->id }}" method="POST">
    @csrf
    @method('PUT')

    Name: <input type="text" name="name" value="{{ $student->name }}"><br>
    Course: <input type="text" name="course" value="{{ $student->course }}"><br>
    Email: <input type="email" name="email" value="{{ $student->email }}"><br>
    Phone: <input type="text" name="phone" value="{{ $student->phone }}"><br>
    City: <input type="text" name="city" value="{{ $student->city }}"><br>
    <button type="submit">Update</button>
</form>
