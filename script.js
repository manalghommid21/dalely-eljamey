let semesters = {
    S1: [],
    S2: []
};

let semesterResults = {
    S1: null,
    S2: null
};

const semesterSelect = document.getElementById("semester");
const courseForm = document.getElementById("courseForm");
const subjectsList = document.getElementById("subjectsList");

const hasTD = document.getElementById("hasTD");
const hasTP = document.getElementById("hasTP");

function updateFields() {
    document.getElementById("tdFields").classList.toggle("hidden", !hasTD.checked);
    document.getElementById("tpFields").classList.toggle("hidden", !hasTP.checked);

    let tdWeight = hasTD.checked ? 20 : 0;
    let tpWeight = hasTP.checked ? 20 : 0;

    document.getElementById("tdWeight").value = tdWeight;
    document.getElementById("tpWeight").value = tpWeight;
    document.getElementById("examWeight").value =
        100 - tdWeight - tpWeight;
}

hasTD.addEventListener("change", updateFields);
hasTP.addEventListener("change", updateFields);

function renderSubjects() {
    const semester = semesterSelect.value;

    subjectsList.innerHTML = "";

    document.getElementById("listTitle").textContent =
        semester === "S1" ? "مواد السداسي الأول" : "مواد السداسي الثاني";

    semesters[semester].forEach(function(subject, index) {
        const row = document.createElement("tr");

        const nameCell = document.createElement("td");
        nameCell.textContent = subject.name;

        const coefficientCell = document.createElement("td");
        coefficientCell.textContent = subject.coefficient;

        const averageCell = document.createElement("td");
        averageCell.textContent = subject.average.toFixed(2);

        const actionCell = document.createElement("td");
        const deleteButton = document.createElement("button");

        deleteButton.textContent = "حذف";
        deleteButton.className = "delete-button";

        deleteButton.addEventListener("click", function() {
            semesters[semester].splice(index, 1);
            semesterResults[semester] = null;

            document.getElementById("semesterResult").textContent = "-- / 20";
            document.getElementById("annualResult").textContent = "-- / 20";

            renderSubjects();
        });

        actionCell.appendChild(deleteButton);

        row.appendChild(nameCell);
        row.appendChild(coefficientCell);
        row.appendChild(averageCell);
        row.appendChild(actionCell);

        subjectsList.appendChild(row);
    });
}

courseForm.addEventListener("submit", function(event) {
    event.preventDefault();

    const name = document.getElementById("courseName").value.trim();
    const coefficient = Number(document.getElementById("coefficient").value);

    const examMark = Number(document.getElementById("examMark").value);
    const examWeight = Number(document.getElementById("examWeight").value);

    const tdMark = Number(document.getElementById("tdMark").value);
    const tdWeight = Number(document.getElementById("tdWeight").value);

    const tpMark = Number(document.getElementById("tpMark").value);
    const tpWeight = Number(document.getElementById("tpWeight").value);

    if (!name || !Number.isInteger(coefficient) || coefficient <= 0) {
        alert("أدخل اسم مادة ومعاملاً صحيحاً.");
        return;
    }

    if (examMark < 0 || examMark > 20 || !Number.isFinite(examMark)) {
        alert("يجب أن تكون علامة الامتحان بين 0 و20.");
        return;
    }

    let totalWeight = examWeight;

    if (examWeight < 0 || examWeight > 100) {
        alert("تحقق من نسبة الامتحان.");
        return;
    }

    if (hasTD.checked) {
        if (!Number.isFinite(tdMark) || tdMark < 0 || tdMark > 20 ||
            !Number.isFinite(tdWeight) || tdWeight < 0 || tdWeight > 100) {
            alert("تحقق من علامة ونسبة الأعمال الموجهة (TD).");
            return;
        }

        totalWeight += tdWeight;
    }

    if (hasTP.checked) {
        if (!Number.isFinite(tpMark) || tpMark < 0 || tpMark > 20 ||
            !Number.isFinite(tpWeight) || tpWeight < 0 || tpWeight > 100) {
            alert("تحقق من علامة ونسبة الأعمال التطبيقية (TP).");
            return;
        }

        totalWeight += tpWeight;
    }

    if (Math.abs(totalWeight - 100) > 0.001) {
        alert("يجب أن يكون مجموع النسب 100%.");
        return;
    }

    let subjectAverage = examMark * examWeight / 100;

    if (hasTD.checked) {
        subjectAverage += tdMark * tdWeight / 100;
    }

    if (hasTP.checked) {
        subjectAverage += tpMark * tpWeight / 100;
    }

    const semester = semesterSelect.value;

    semesters[semester].push({
        name: name,
        coefficient: coefficient,
        average: subjectAverage
    });

    semesterResults[semester] = null;

    document.getElementById("semesterResult").textContent = "-- / 20";
    document.getElementById("annualResult").textContent = "-- / 20";

    courseForm.reset();
    updateFields();
    renderSubjects();
});

document.getElementById("calculateButton").addEventListener("click", function() {
    const semester = semesterSelect.value;
    const subjects = semesters[semester];

    if (subjects.length === 0) {
        alert("أضف مادة واحدة على الأقل أولاً.");
        return;
    }

    let totalPoints = 0;
    let totalCoefficients = 0;

    subjects.forEach(function(subject) {
        totalPoints += subject.average * subject.coefficient;
        totalCoefficients += subject.coefficient;
    });

    const average = totalPoints / totalCoefficients;

    semesterResults[semester] = average;

    document.getElementById("semesterResult").textContent =
        average.toFixed(2) + " / 20";

    document.getElementById("annualResult").textContent = "-- / 20";
});

document.getElementById("annualButton").addEventListener("click", function() {
    const s1 = semesterResults.S1;
    const s2 = semesterResults.S2;

    if (s1 === null || s2 === null) {
        alert("احسب معدل السداسي الأول والسداسي الثاني أولاً.");
        return;
    }

    const annualAverage = (s1 + s2) / 2;

    document.getElementById("annualResult").textContent =
        annualAverage.toFixed(2) + " / 20";
});

semesterSelect.addEventListener("change", function() {
    renderSubjects();

    const result = semesterResults[semesterSelect.value];

    document.getElementById("semesterResult").textContent =
        result === null ? "-- / 20" : result.toFixed(2) + " / 20";
});

updateFields();
renderSubjects();