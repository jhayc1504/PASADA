/**
 * WEBSITE: https://themefisher.com
 * TWITTER: https://twitter.com/themefisher
 * FACEBOOK: https://www.facebook.com/themefisher
 * GITHUB: https://github.com/themefisher/
 */

/* ====== Index ======

1. CALENDAR JS

====== End ======*/
document.addEventListener("DOMContentLoaded", function () {
  var calendarEl = document.getElementById("calendar");
  var year = new Date().getFullYear();
  var month = new Date().getMonth() + 1;

  // Helper function to add leading zeros
  function n(n) {
      return n > 9 ? "" + n : "0" + n;
  }

  month = n(month);

  var calendar = new FullCalendar.Calendar(calendarEl, {
      plugins: ["dayGrid"],
      defaultView: "dayGridMonth",

      eventRender: function (info) {
          var ntoday = moment().format("YYYYMMDD");
          var eventStart = moment(info.event.start).format("YYYYMMDD");
          info.el.setAttribute("title", info.event.extendedProps.description);
          info.el.setAttribute("data-toggle", "tooltip");
          if (eventStart < ntoday) {
              info.el.classList.add("fc-past-event");
          } else if (eventStart == ntoday) {
              info.el.classList.add("fc-current-event");
          } else {
              info.el.classList.add("fc-future-event");
          }
      },

      events: [
          {
              title: "Yoga Class",
              description: "Yoga class for beginners",
              start: year + "-" + month + "-01T10:00:00",
              end: year + "-" + month + "-01T11:30:00",
          },
          {
              title: "Pilates Class",
              description: "Intermediate Pilates session",
              start: year + "-" + month + "-03T14:30:00",
              end: year + "-" + month + "-03T16:00:00",
          },
          {
              title: "Spin Class",
              description: "High-intensity spinning workout",
              start: year + "-" + month + "-05T18:00:00",
              end: year + "-" + month + "-05T19:30:00",
          },
          {
              title: "Body Pump",
              description: "Strength training with weights",
              start: year + "-" + month + "-07T16:00:00",
              end: year + "-" + month + "-07T17:30:00",
          },
          {
              title: "Zumba",
              description: "Fun dance fitness class",
              start: year + "-" + month + "-09T17:00:00",
              end: year + "-" + month + "-09T18:30:00",
          },
      ],
  });

  calendar.render();
});
