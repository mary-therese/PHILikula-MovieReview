document.getElementById("ms-button").addEventListener("click", () => {
    const title = document.getElementById("ms-input").value.trim();

    if (!title) {
        alert("Please enter a movie title.");
        return;
    }

    fetch("api-movie.php?title=" + encodeURIComponent(title))
        .then(res => res.json())
        .then(data => {
            if (data.Response === "False") {
                alert("Movie not found.");
                return;
            }

  
            document.getElementById("ms-movie-title").innerText = data.Title;
            document.getElementById("ms-released").innerText = data.Released;
            document.getElementById("ms-genre").innerText = data.Genre;
            document.getElementById("ms-actors").innerText = data.Actors;
            document.getElementById("ms-plot").innerText = data.Plot;
            document.getElementById("ms-poster").src = data.Poster;

  
            const r = document.getElementById("ms-ratings");
            r.innerHTML = "";

            if (data.Ratings) {
                data.Ratings.forEach(rate => {
                    const badge = document.createElement("span");
                    badge.classList.add("ms-rating-badge");
                    badge.innerText = `${rate.Source}: ${rate.Value}`;
                    r.appendChild(badge);
                });
            }

    
            const result = document.getElementById("ms-result");
            result.classList.add("show");

        })
        .catch(err => {
            console.error(err);
            alert("Error fetching movie data.");
        });
});
