<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="/date/store" method="post" class="mb-2 hidden">
                        @csrf
                        <input type="datetime-local" name="start" id="start">
                        <input type="datetime-local" name="end" id="end">
                        <button id="submitBtn">Submit</button>
                    </form>
                    <div id="calendar"
                         data-user-id="{{ Auth::id() }}"
                         data-is-admin="{{ Auth::user()->email === 'admin@gmail.com' ? 'true' : 'false' }}">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", async function() {
            let response = await axios.get('/get-dates');
            let dates = response.data;

            var calendarEl = document.getElementById("calendar");

            const currentUserId = parseInt(calendarEl.dataset.userId);
            const isAdmin = calendarEl.dataset.isAdmin === 'true';

            var calendar = new FullCalendar.Calendar(calendarEl, {
                headerToolbar: {
                    left: "prev,next,dayGridMonth,timeGridWeek,timeGridDay",
                    center: "title",
                    right: "listMonth,listWeek,listDay",
                },
                views: {
                    listDay: {
                        buttonText: "Day dates",
                    },
                    listWeek: {
                        buttonText: "Week dates",
                    },
                    listMonth: {
                        buttonText: "Month dates",
                    },
                    timeGridWeek: {
                        buttonText: "Week",
                    },
                    timeGridDay: {
                        buttonText: "nhar",
                    },
                    dayGridMonth: {
                        buttonText: "Month",
                    },
                },
                initialView: "timeGridWeek", //* initial view (chhar, nhar, simana)
                slotMinTime: "09:00:00", //* displays the minmum time on calendar
                slotMaxTime: "23:00:00", //* displays the maximum time on calendar
                nowIndicator: true, //* add a red line on the now time
                selectable: true, //* allow user to select a slot time
                selectMirror: true, //* add background color to the selected slot time
                selectOverlap: true, //* allow multiple user to reserve at the same time
                weekends: true,

                // Enable editing capabilities
                editable: true,
                eventResizableFromStart: true,
                eventDurationEditable: true,
                eventStartEditable: true,

                events: dates,
                selectAllow: function(selectInfo) {
                    let now = new Date();
                    return selectInfo.start >= now;
                },

                select: (info) => {
                    let startTime = info.startStr.slice(0, info.startStr.length - 6)
                    let endTime = info.endStr.slice(0, info.startStr.length - 6)

                    start.value = startTime
                    end.value = endTime
                    submitBtn.click()
                },

                eventDrop: function(info) {
                    updateEvent(info.event);
                },

                eventResize: function(info) {
                    updateEvent(info.event);
                },
                eventClick: function(info) {
                    const eventOwner = info.event.extendedProps.owner;
                    const ownerName = info.event.extendedProps.ownerName;

                    if (isAdmin) {
                        const message = eventOwner === currentUserId
                            ? 'Are you sure you want to delete your reservation?'
                            : `Are you sure you want to delete ${ownerName}'s reservation?`;

                        if (confirm(message)) {
                            deleteEvent(info.event);
                        }
                    } else if (eventOwner === currentUserId) {
                        if (confirm('Are you sure you want to delete this reservation?')) {
                            deleteEvent(info.event);
                        }
                    } else {
                        alert(`This reservation belongs to ${ownerName}. You can only delete your own reservations.`);
                    }
                }
            });
            calendar.render();


            async function updateEvent(event) {
                try {
                    const response = await axios.put(`/date/update/${event.id}`, {
                        start: event.startStr.slice(0, event.startStr.length - 6),
                        end: event.endStr.slice(0, event.endStr.length - 6)
                    });

                    if (response.status === 200) {
                        console.log('Event updated successfully');
                    }
                } catch (error) {
                    console.error('Error updating event:', error);
                    event.revert();
                }
            }


            async function deleteEvent(event) {
                try {
                    const response = await axios.delete(`/date/delete/${event.id}`);

                    if (response.status === 200) {
                        event.remove();
                        console.log('Event deleted successfully');
                    }
                } catch (error) {
                    console.error('Error deleting event:', error);
                }
            }
        });
    </script>
</x-app-layout>