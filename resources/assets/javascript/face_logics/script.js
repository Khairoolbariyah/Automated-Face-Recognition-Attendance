var labels = [];
let sendingData = false;
let videoStream = null;
let presentStudents = [];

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
        document.getElementById("studentTableContainer").innerHTML = response.html;
      } else {
        console.error("Error:", response.message);
      }
    }
  };

  xhr.send(
    "courseID=" + encodeURIComponent(selectedCourseID) +
    "&unitID=" + encodeURIComponent(selectedUnitCode) +
    "&venueID=" + encodeURIComponent(selectedVenue)
  );
}

function markAttendance(currentDetectedFaces) {
  document.querySelectorAll("#studentTableContainer tr").forEach((row, index) => {
    if (index === 0) return; // Skip header row
    const regNo = row.cells[0].innerText.trim();
    const currentStatus = row.cells[5].innerText.trim();

    // If already present, do nothing
    if (currentStatus === "present") return;

    // Mark as present if detected now
    if (currentDetectedFaces.includes(regNo)) {
      row.cells[5].innerText = "present";
      if (!presentStudents.includes(regNo)) {
        presentStudents.push(regNo);
      }
    } else {
      // If still not detected, mark as absent only if empty
      if (currentStatus === "") {
        row.cells[5].innerText = "absent";
      }
    }
  });

  console.log("Confirmed Present Students:", presentStudents);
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
    faceapi.nets.faceLandmark68Net.loadFromUri("models")
  ])
    .then(() => {
      modelsLoaded = true;
      console.log("Models loaded successfully");
    })
    .catch(() => {
      alert("Models not loaded. Please check your model folder location.");
    });

  startButton.addEventListener("click", async () => {
    videoContainer.style.display = "flex";
    if (!webcamStarted && modelsLoaded) {
      startWebcam();
      webcamStarted = true;
    }
  });

  function startWebcam() {
    navigator.mediaDevices.getUserMedia({ video: true, audio: false })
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
          const img = await faceapi.fetchImage(`resources/labels/${label}/${i}.png`);
          const detection = await faceapi.detectSingleFace(img)
            .withFaceLandmarks()
            .withFaceDescriptor();

          if (detection) {
            descriptions.push(detection.descriptor);
          } else {
            console.warn(`No face in ${label}/${i}.png`);
          }
        } catch (err) {
          console.error(`Error loading ${label}/${i}.png:`, err);
        }
      }

      if (descriptions.length > 0) {
        labeledDescriptors.push(new faceapi.LabeledFaceDescriptors(label, descriptions));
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
      const context = canvas.getContext("2d");
      context.clearRect(0, 0, canvas.width, canvas.height);

      const currentDetected = [];

      const results = resizedDetections.map((d) =>
        faceMatcher.findBestMatch(d.descriptor)
      );

      results.forEach((result, i) => {
        const label = result.label;
        if (label !== "unknown") {
          currentDetected.push(label);
        }

        const box = resizedDetections[i].detection.box;
        const drawBox = new faceapi.draw.DrawBox(box, { label });
        drawBox.draw(canvas);
      });

      markAttendance(currentDetected);
    }, 100);
  });
}

function sendAttendanceDataToServer() {
  const attendanceData = [];

  document.querySelectorAll("#studentTableContainer tr").forEach((row, index) => {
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
          showMessage(response.message || "Attendance recorded successfully.");
        } catch (e) {
          showMessage("Error: Could not parse server response.");
          console.error(e);
        }
      } else {
        showMessage("Error: Unable to record attendance. HTTP Status: " + xhr.status);
        console.error("HTTP Error", xhr.status, xhr.statusText);
      }
    }
  };

  xhr.send(JSON.stringify(attendanceData));
}

function showMessage(message) {
  const messageDiv = document.getElementById("messageDiv");
  messageDiv.style.display = "block";
  messageDiv.innerHTML = message;
  messageDiv.style.opacity = 1;
  console.log(message);
  setTimeout(() => {
    messageDiv.style.opacity = 0;
  }, 5000);
}

function stopWebcam() {
  if (videoStream) {
    const tracks = videoStream.getTracks();
    tracks.forEach(track => track.stop());
    document.getElementById("video").srcObject = null;
    videoStream = null;
  }
}

document.getElementById("endAttendance").addEventListener("click", function () {
  sendAttendanceDataToServer();
  document.querySelector(".video-container").style.display = "none";
  stopWebcam();
});

function addLecture() {
  const container = document.createElement("div");
  container.classList.add("lecture-entry");

  container.innerHTML = `...`; // Your dynamic form fields go here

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

      const res = await fetch("check_time_conflict.php", { method: "POST", body: formData });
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

document.getElementById('sendEmailsBtn').addEventListener('click', function () {
  if (confirm("Are you sure you want to send attendance emails to all students?")) {
    fetch('resources/pages/lecture/sendAttendanceEmails.php', {
      method: 'POST'
    })
      .then(response => response.json())
      .then(data => {
        alert(data.message);
      })
      .catch(error => {
        alert("Error sending emails.");
        console.error(error);
      });
  }
});
