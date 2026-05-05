@if ($audio)
    <audio controls style="width: 100%;">
        <source src="{{ url($audio) }}" type="audio/mpeg">
        المتصفح لا يدعم تشغيل الصوت
    </audio>
@else
    <p>لا يوجد تسجيل صوتي</p>
@endif