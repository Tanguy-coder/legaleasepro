@extends('layouts.base')

@section('title')
Calendrier
@endsection

@section('extra-css')
<link rel="stylesheet" href="{{ asset('css/fullcalendar/bootstrap.min.css') }}">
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
<style>
    .custom-event-title {
        background-color: white; /* Couleur de fond que vous souhaitez */
        color: black; /* Couleur du texte */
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
<!-- Modal pour les détails de l'événement -->
<div class="modal fade" id="eventModal" tabindex="-1" role="dialog" aria-labelledby="eventModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="eventModalLabel">Détails de l'événement</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="eventDetails">
                    <!-- Contenu des détails de l'événement ici -->
                </div>
            </div>
            {{-- <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
            </div> --}}
        </div>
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
                        classNames: ['custom-event-title'], // Utilisation de la classe personnalisée
                        description: "Avec {{ $rdv->client->nom }} {{ $rdv->client->prenom }} pour {{ $rdv->commentaire }}",
                        url: "{{ route('rdvs.index') }}",
                        extendedProps: {
                            lieu: 'Salle de conférence A',
                            organisateur: 'John Doe'
                        }
                    },
                @endforeach
            ],
            eventClick: function (info) {
                // Récupérer les détails de l'événement
                var event = info.event;
                var title = event.title;
                var description = event.extendedProps.description;

                // Afficher les détails dans le modal
                $('#eventModal').modal('show');
                $('#eventModalLabel').text(title);
                $('#eventDetails').html('<p>' + description + '</p>');

                // Empêcher le comportement par défaut (ouvrir un lien dans le navigateur)
                info.jsEvent.preventDefault();
            }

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
