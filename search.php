<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
        .highlight {
            background-color: yellow;
            font-weight: bold;
        }

        .search-results {
            position: absolute;
            background: white;
            width: 100%;
            z-index: 1000;
            border: 1px solid #ddd;
        }

        .search-results a {
            display: block;
            padding: 8px;
            text-decoration: none;
            color: black;
        }

        .search-results a:hover {
            background-color: #f8f9fa;
        }

        #search{
            margin: 10px;
        }

    </style>

</head>
<body>
    <!-- search.php -->

    <div class="position-relative" id="search">
        <input type="text" id="searchInput" class="form-control" placeholder="Search...." onkeyup="searchPages()">
        <div id="searchResults" class="search-results"></div>
    </div>


<script>
const pages = [
    { name: "Home", url: "index.php" },
    { name: "About Us", url: "about.php" },
    { name: "Course Details", url: "courseDetail.html" },
    { name: "Course Prices", url: "coursePrice.html" },
    { name: "Trainers", url: "#hCoach" },
    { name: "Classes & Schedules", url: "#hSchedule" },
    { name: "Blogs", url: "blog.html" },
    { name: "Login", url: "login.php" },
    { name: "Sign Up", url: "signup.php" },
    { name: "Contact Us", url: "contact.php" },
    { name: "Gallery", url: "gallery.html" },
    { name: "Offers", url: "#hOffer" },
    { name: "Logout", url: "logout.php" },
    { name: "Edit Profile", url: "editProfile.php" },
    { name: "Buy Class", url: "buyClass.php" }
];

function searchPages() {
    let input = document.getElementById("searchInput").value.toLowerCase();
    let resultsDiv = document.getElementById("searchResults");
    resultsDiv.innerHTML = "";

    if (input === "") {
        resultsDiv.style.display = "none";
        return;
    }

    let filteredPages = pages.filter(page => page.name.toLowerCase().includes(input));

    if (filteredPages.length > 0) {
        resultsDiv.style.display = "block";
        filteredPages.forEach(page => {
            let regex = new RegExp(input, "gi");
            let highlightedName = page.name.replace(regex, match => `<span class="highlight">${match}</span>`);
            resultsDiv.innerHTML += `<a href="${page.url}">${highlightedName}</a>`;
        });
    } else {
        resultsDiv.style.display = "none";
    }
}
</script>

</body>
</html>
