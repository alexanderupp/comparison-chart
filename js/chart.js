(() => {
	document.addEventListener("DOMContentLoaded", () => {
		/**
		 * Create the SortHandler instances to handle sorting the rows
		 */
		document.querySelectorAll(".comparison-chart").forEach((chart) => {
			const sortHandler = new SortHandler(chart);

			chart.querySelector(".comparison-chart__sort select").addEventListener("change", function(event) {
				switch(this.value) {
					case "default":
						sortHandler.sortDefault();
						break;
					case "rating":
						sortHandler.sortRating();
						break;
					case "reviews":
						sortHandler.sortReviews();
						break;
					default:
						console.error(this.value);
						return;
				}
			});
		});

		/**
		 * Form submission handler
		 * Doesn't actually do anything
		 */
		document.querySelectorAll(".comparison-chart__form form").forEach((form) => {
			form.addEventListener("submit", (event) => {
				event.preventDefault();

				const formData = new FormData(form);

				console.log(formData);
				alert("This form doesn't actually submit in this demo.");

				return false;
			});
		});

		/**
		 * "More Links" click handler
		 */
		document.querySelectorAll(".comparison-chart__row-cta button.btn-viewmore").forEach((btn) => {
			btn.addEventListener("click", (event) => {
				event.preventDefault();
				btn.parentElement.querySelector(".request-viewmore_list").classList.add("show");
				btn.remove();
			});
		});

		/**
		 * "Request Intro" buttons click handler
		 */
		document.querySelectorAll(".comparison-chart__row-cta button.request-cta").forEach((btn) => {
			btn.addEventListener("click", (event) => {
				const companyID = btn.dataset["id"];
				const companyName = btn.parentElement.parentElement.dataset["name"];

				/**
				 * Honestly, I don't like this part.
				 * 
				 * I wasn't planning on making things this in-depth so I have
				 * to retro fit everything to work since I've sunk a lot more
				 * time into this than originally planned.
				 */
				const formID = (btn.parentElement.parentElement.parentElement.className.split(" "))[0];

				const form = document.querySelector(`#chart-form-${formID}`);

				if(!form) {
					console.error("Could not select the request form.", formID);
					
					// Generic alert for the user's sake
					alert("There was an error.");
					return;
				}

				form.querySelector(".chart-form-company").textContent = companyName;
				form.querySelector(".chart-form-companyid").value = companyID;

				form.style.display = "flex";
			});
		});

		/**
		 * Form close button handler
		 */
		document.querySelectorAll(".form-close")?.forEach((btn) => {
			btn.addEventListener("click", (event) => {
				event.preventDefault();

				const formID = btn.dataset["form"];
				console.log(formID);

				document.querySelector(`#${formID}`).style.display = "none";
			});
		});
	});

	class SortHandler {
		#form;
		#rows = [];

		constructor(form) {
			this.#form = form;
			this.#rows = form.querySelectorAll(".comparison-chart__row");
		}

		sortDefault() {
			this.#rows.forEach((row, index) => {
				row.style.order = index;
			});
		}

		sortRating() {
			let temp = [];

			this.#rows.forEach((row, index) => {
				temp.push(row.dataset["rating"] + "-" + index);
			});

			temp.sort();
			temp.reverse();

			this.#orderRows(temp);

			// const temp = this.#rows.map(
			// 	(values) => values.dataset["rating"] + "-" + values.dataset["name"]
			// );
		}

		sortReviews() {
			let temp = [];

			this.#rows.forEach((row, index) => {
				// This is not a good way to do this
				let reviews = ("000000" + row.dataset["reviews"]);
				temp.push(reviews.substring(reviews.length - 5) + "-" + index);
			});

			temp.sort();
			temp.reverse();

			this.#orderRows(temp);
		}

		#orderRows(rows) {
			rows.forEach((row, index) => {
				let rowIndex = parseInt(row.substring(row.indexOf("-") + 1)) ?? 1;

				this.#rows[rowIndex].style.order = index;
			});
		}
	}
})();