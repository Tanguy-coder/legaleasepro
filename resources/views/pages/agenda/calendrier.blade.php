@extends('layouts.base')

@section('title')
Calendrier
@endsection

@section('extra-css')
{{-- <link rel="stylesheet" href="{{ asset('css/fullcalendar/bootstrap.min.css') }}"> --}}
<link rel="stylesheet" href="{{ asset('css/fullcalendar/main.css') }}">
<link rel="stylesheet" href="{{ asset('css/fullcalendar/all.min.css') }}"/>
<link href='{{ asset('css/fullcalendar/all.css') }}' rel='stylesheet'>
<link rel="stylesheet" href="{{ asset('css/fullcalendar/bootstrap-datetimepicker.css') }}" />
<style>

    #calendar {
        background-color: #ffffff;
            background-image: none;
            background-repeat: repeat-x;
            box-shadow: none;
            color: #333333;
            text-shadow: none;
    }
</style>


@endsection

@section('content')
<div id='mainContent'>
    <div class="ibox-content">
        {{-- {{ dd($rdvs) }} --}}
        <div id='calendar'></div>
    </div>
</div>
@endsection

@section('extra-js')
<link rel="stylesheet" href="{{ asset('js/index.global.js') }}">
<script src='{{ asset(' js/fullCalendar/moment.min.js') }}'></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var calendarEl = document.getElementById('calendar');

        var calendar = new FullCalendar.Calendar(calendarEl, {
            locale: 'fr',
            eventDisplay: 'block',
            firstDay: 1,


            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            locale: 'fr',
            editable: true,
            droppable: true, // this allows things to be dropped onto the calendar
            dayMaxEvents: true, // allow "more" link when too many events
            events: [

            @foreach($rdvs as $rdv)
            {
            title: "{{ $rdv->objet }}",
            start: "{{ $rdv->date }}",
            classNames: ['fc-state-default','fc-state-default','.fc-button','fc-state-active'],
            },
            @endforeach

            ],
            eventClick: function (el) {
                el.jsEvent.preventDefault();
                $("#showEventModal").modal('show');
                $("#showEventModal").on('shown.bs.modal', function (e) {
                    $('#loading_zone').hide();
                    $('#target_zone').show();
                });
                $("#target_zone").load(decodeURIComponent( el.event.id));

                console.log($("#target_zone"));
            },

        });

        calendar.render();

    });

</script>
<script src="{{ asset('js/fullCalendar/jquery-3.3.1.min.js') }}"></script>
<script src="{{ asset('js/fullCalendar/bootstrap-datetimepicker.min.js') }}"></script>
<script src="{{ asset('js/fullCalendar/main.js') }}"></script>
<script src="{{ asset('js/fullCalendar/locales-all.min.js') }}"></script>
{{-- <script src="{{ asset('js/fullCalendar/bootstrap.bundle.min.js') }}"> --}}
</script>
@endsection
