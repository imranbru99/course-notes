@extends('layouts.app')

@section('title', 'Coursenote')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Lagos</p>
        <h1>Coursenote</h1>
        <p>Coursenote ties a note to a course, a lesson number, and the assignment it serves.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Course</a>
        </div>
        <ul><li><strong>Course</strong> — stored on each Course Notes record.</li><li><strong>Lesson</strong> — stored on each Course Notes record.</li><li><strong>Note</strong> — stored on each Course Notes record.</li><li><strong>Assignment</strong> — stored on each Course Notes record.</li></ul>
    </div>
</section>
@endsection
