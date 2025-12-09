<!DOCTYPE html>
<html lang="en">
<head>
    <title>Calendar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .calendar {
            max-width: 350px;
            margin: 10px auto;
            font-size: 14px;
        }
        .calendar th, .calendar td {
            width: 14.28%;
            height: 40px;
            text-align: center;
            vertical-align: middle;
            font-size: 14px;
            padding: 5px;
        }
        .today div {
            background-color: red;
            color: white;
            font-weight: bold;
            border-radius: 50%;
            display: inline-block;
            width: 25px;
            height: 25px;
            line-height: 25px;
            font-size: 12px;
        }
    
        .btn-primary {
            border-radius: 20px;
            padding: 10px 20px;
            font-weight: bold;
            background-color: #ffcc00;
            border: none;
            color: black;
        }
        .btn-primary:hover {
            background-color: #ffaa00;
            color: white;
        }
    </style>
</head>
<body>

<div class="container text-center">
    <h4 id="monthYear" class="mt-2"></h4>
    <div class="d-flex justify-content-center my-2">
        <button class="btn btn-primary me-1" onclick="prevMonth()">Prev</button>
        <button class="btn btn-primary" onclick="nextMonth()">Next</button>
    </div>
    <table class="table table-bordered calendar">
        <thead class="table-dark">
            <tr>
                <th>Sun</th>
                <th>Mon</th>
                <th>Tue</th>
                <th>Wed</th>
                <th>Thu</th>
                <th>Fri</th>
                <th>Sat</th>
            </tr>
        </thead>
        <tbody id="calendarBody"></tbody>
    </table>
</div>

<script>
    let currentDate = new Date();

    function generateCalendar(year, month) {
        const monthYear = document.getElementById("monthYear");
        const calendarBody = document.getElementById("calendarBody");
        calendarBody.innerHTML = "";

        const months = ["January", "February", "March", "April", "May", "June", 
                        "July", "August", "September", "October", "November", "December"];
        monthYear.textContent = `${months[month]} ${year}`;

        const firstDay = new Date(year, month, 1).getDay();
        const lastDate = new Date(year, month + 1, 0).getDate();
        const today = new Date();

        let date = 1;
        for (let i = 0; i < 6; i++) {
            let row = document.createElement("tr");

            for (let j = 0; j < 7; j++) {
                let cell = document.createElement("td");

                if (i === 0 && j < firstDay) {
                    cell.textContent = "";
                } else if (date > lastDate) {
                    cell.textContent = "";
                } else {
                    let dateDiv = document.createElement("div");
                    dateDiv.textContent = date;

                    if (year === today.getFullYear() && month === today.getMonth() && date === today.getDate()) {
                        cell.classList.add("today");
                    }

                    cell.appendChild(dateDiv);
                    date++;
                }
                row.appendChild(cell);
            }
            calendarBody.appendChild(row);
        }
    }

    function prevMonth() {
        currentDate.setMonth(currentDate.getMonth() - 1);
        generateCalendar(currentDate.getFullYear(), currentDate.getMonth());
    }

    function nextMonth() {
        currentDate.setMonth(currentDate.getMonth() + 1);
        generateCalendar(currentDate.getFullYear(), currentDate.getMonth());
    }

    generateCalendar(currentDate.getFullYear(), currentDate.getMonth());
</script>

</body>
</html>
