var labels = [];
let detectedFaces = [];
let sendingData = false;

function updateTable() {
  var selectedCourseID = document.getElementById("courseSelect").value;
  var selectedUnitCode = document.getElementById("unitSelect").value;
 var selectedVenue = document.getElementById("venueSelect").value;
  var xhr = new XMLHttpRequest();
  xhr.open("POST", "resources/pages/lecture/manageFolder.php", true);
  xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

  xhr.onreadystatechange = function () {
    if (xhr.readyState === 4 && xhr.status === 200) {
      var response = JSON.parse(xhr.responseText);
      if (response.status === "success") {
        labels = response.data;

        if (selectedCourseID && selectedUnitCode && selectedVenue) {
          updateOtherElements();
        }
        document.getElementById("studentTableContainer").innerHTML =
          response.html;
      } else {
        console.error("Error:", response.message);
      }
    }
  };
  xhr.send(
    "courseID=" +
      encodeURIComponent(selectedCourseID) +
      "&unitID=" +
      encodeURIComponent(selectedUnitCode) +
      "&venueID=" +
      encodeURIComponent(selectedVenue)
  );
}

function markAttendance(detectedFaces) {
  document.querySelectorAll("#studentTableContainer tr").forEach((row) => {
    const registrationNumber = row.cells[0].innerText.trim();
    if (detectedFaces.includes(registrationNumber)) {
      row.cells[5].innerText = "present";
    }
  });
}

function updateOtherElements() {
  const video = document.getElementById("video");
  const videoContainer = document.querySelector(".video-container");
  const startButton = document.getElementById("startButton");
  let webcamStarted = false;
  let modelsLoaded = false;

  Promise.all([
    faceapi.nets.ssdMobilenetv1.loadFromUri("models"),
    faceapi.nets.faceRecognitionNet.loadFromUri("models"),
    faceapi.nets.faceLandmark68Net.loadFromUri("models"),
  ])
    .then(() => {
      modelsLoaded = true;
      console.log("models loaded successfully");
    })
    .catch(() => {
      alert("models not loaded, please check your model folder location");
    });
  startButton.addEventListener("click", async () => {
    videoContainer.style.display = "flex";
    if (!webcamStarted && modelsLoaded) {
      startWebcam();
      webcamStarted = true;
    }
  });

  function startWebcam() {
    navigator.mediaDevices
      .getUserMedia({
        video: true,
        audio: false,
      })
      .then((stream) => {
        video.srcObject = stream;
        videoStream = stream;
      })
      .catch((error) => {
        console.error(error);
      });
  }
  async function getLabeledFaceDescriptions() {
    const labeledDescriptors = [];

    for (const label of labels) {
      const descriptions = [];

      for (let i = 1; i <= 5; i++) {
        try {
          const img = await faceapi.fetchImage(
            `resources/labels/${label}/${i}.png`
          );
          const detections = await faceapi
            .detectSingleFace(img)
            .withFaceLandmarks()
            .withFaceDescriptor();

          if (detections) {
            descriptions.push(detections.descriptor);
          } else {
            console.log(`No face detected in ${label}/${i}.png`);
          }
        } catch (error) {
          console.error(`Error processing ${label}/${i}.png:`, error);
        }
      }

      if (descriptions.length > 0) {
        detectedFaces.push(label);
        labeledDescriptors.push(
          new faceapi.LabeledFaceDescriptors(label, descriptions)
        );
      }
    }

    return labeledDescriptors;
  }

  video.addEventListener("play", async () => {
    const labeledFaceDescriptors = await getLabeledFaceDescriptions();
    const faceMatcher = new faceapi.FaceMatcher(labeledFaceDescriptors);

    const canvas = faceapi.createCanvasFromMedia(video);
    videoContainer.appendChild(canvas);

    const displaySize = { width: video.width, height: video.height };
    faceapi.matchDimensions(canvas, displaySize);

    setInterval(async () => {
      const detections = await faceapi
        .detectAllFaces(video)
        .withFaceLandmarks()
        .withFaceDescriptors();

      const resizedDetections = faceapi.resizeResults(detections, displaySize);

      canvas.getContext("2d").clearRect(0, 0, canvas.width, canvas.height);

      const results = resizedDetections.map((d) => {
        return faceMatcher.findBestMatch(d.descriptor);
      });
       results.forEach((result) => {
        const label = result.label;
        if (
          label !== "unknown" &&
          !detectedFaces.includes(label)
        ) {
          detectedFaces.push(label);
        }
      });

      // ✅ Mark attendance for all detected
      markAttendance(detectedFaces);

      results.forEach((result, i) => {
        const box = resizedDetections[i].detection.box;
        const drawBox = new faceapi.draw.DrawBox(box, {
          label: result,
        });
        drawBox.draw(canvas);
      });
    }, 100);
  });
}

function sendAttendanceDataToServer() {
  const attendanceData = [];

  document
    .querySelectorAll("#studentTableContainer tr")
    .forEach((row, index) => {
      if (index === 0) return;
      const studentID = row.cells[0].innerText.trim();
      const course = row.cells[2].innerText.trim();
      const unit = row.cells[3].innerText.trim();
      const attendanceStatus = row.cells[5].innerText.trim();

      attendanceData.push({ studentID, course, unit, attendanceStatus });
    });

  const xhr = new XMLHttpRequest();
  xhr.open("POST", "handle_attendance", true);
  xhr.setRequestHeader("Content-Type", "application/json");

  xhr.onreadystatechange = function () {
    if (xhr.readyState === 4) {
      if (xhr.status === 200) {
        try {
          const response = JSON.parse(xhr.responseText);

          if (response.status === "success") {
            showMessage(
              response.message || "Attendance recorded successfully."
            );
          } else {
            showMessage(
              response.message ||
                "An error occurred while recording attendance."
            );
          }
        } catch (e) {
          showMessage("Error: Failed to parse the response from the server.");
          console.error(e);
        }
      } else {
        showMessage(
          "Error: Unable to record attendance. HTTP Status: " + xhr.status
        );
        console.error("HTTP Error", xhr.status, xhr.statusText);
      }
    }
  };

  xhr.send(JSON.stringify(attendanceData));
}
function showMessage(message) {
  var messageDiv = document.getElementById("messageDiv");
  messageDiv.style.display = "block";
  messageDiv.innerHTML = message;
  console.log(message);
  messageDiv.style.opacity = 1;
  setTimeout(function () {
    messageDiv.style.opacity = 0;
  }, 5000);
}
function stopWebcam() {
  if (videoStream) {
    const tracks = videoStream.getTracks();

    tracks.forEach((track) => {
      track.stop();
    });

    video.srcObject = null;
    videoStream = null;
  }
}
//xxx
document.getElementById("endAttendance").addEventListener("click", function () {
  sendAttendanceDataToServer();
  const videoContainer = document.querySelector(".video-container");
  videoContainer.style.display = "none";
  stopWebcam();
});

function addLecture() {
    const container = document.createElement("div");
    container.classList.add("lecture-entry");

    container.innerHTML = `...`; // keep your existing form fields here

    document.getElementById("lecture-section").appendChild(container);

    const venueInput = container.querySelector("select[name='lecture_venue[]']");
    const dateInput = container.querySelector("input[name='lecture_date[]']");
    const startInput = container.querySelector("input[name='start_time[]']");
    const endInput = container.querySelector("input[name='end_time[]']");

    const validateConflict = async () => {
        const venue = venueInput.value;
        const date = dateInput.value;
        const start = startInput.value;
        const end = endInput.value;

        if (venue && date && start && end) {
            const formData = new FormData();
            formData.append("venue", venue);
            formData.append("date", date);
            formData.append("start", start);
            formData.append("end", end);

            const res = await fetch("check_time_conflict.php", {
                method: "POST",
                body: formData
            });

            const result = await res.text();
            if (result === "conflict") {
                alert(`⚠ Time conflict detected in ${venue} on ${date} from ${start} to ${end}. Please choose another time.`);
                startInput.value = "";
                endInput.value = "";
            }
        }
    };

    venueInput.addEventListener("change", validateConflict);
    dateInput.addEventListener("change", validateConflict);
    startInput.addEventListener("change", validateConflict);
    endInput.addEventListener("change", validateConflict);
}
document.getElementById("sendEmailsBtn").addEventListener("click", function () {
    if (confirm("Send attendance emails to students?")) {
        const attendanceData = [];

        document.querySelectorAll("#studentTableContainer tr").forEach((row, index) => {
            if (index === 0) return; // skip header
            const studentID = row.cells[0].innerText.trim();
            const course = row.cells[2].innerText.trim();
            const unit = row.cells[3].innerText.trim();
            const attendanceStatus = row.cells[5].innerText.trim();

            if (studentID && course && unit && attendanceStatus) {
                attendanceData.push({ studentID, course, unit, attendanceStatus });
            }
        });

        if (attendanceData.length === 0) {
            alert("No attendance data found to send.");
            return;
        }

        fetch("resources/pages/lecture/sendAttendanceEmails.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(attendanceData)
        })
        .then(response => response.text())
        .then(text => {
            try {
                const data = JSON.parse(text);
                if (data.status === "success") {
                    alert(`✅ Emails sent.\nSent: ${data.sent}\nFailed: ${data.failed.length}`);
                    if (data.failed.length > 0) {
                        console.warn("Failed emails:", data.failed);
                    }
                } else {
                    alert("❌ Failed to send emails: " + (data.message || "Unknown error"));
                }
            } catch (error) {
                console.error("Invalid JSON response. Server returned:\n", text);
                alert("Unexpected server response. Check console for details.");
            }
        })
        .catch(error => {
            console.error("Fetch error:", error);
            alert("Network error occurred while sending emails.");
        });
    }
});

