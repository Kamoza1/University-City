document.addEventListener('DOMContentLoaded', function () {
    fetch('data.php')
        .then(response => response.json())
        .then(data => {
            document.getElementById('totalUsers').innerText = data.totalUsers;
            document.getElementById('verifiedUsers').innerText = data.verifiedUsers;
            document.getElementById('unverifiedUsers').innerText = data.unverifiedUsers;
            document.getElementById('websiteHits').innerText = data.websiteHits;
            document.getElementById('totalNotes').innerText = data.totalNotes;
            document.getElementById('totalFeedback').innerText = data.totalFeedback;
            document.getElementById('totalNotification').innerText = data.totalNotification;

            const genderCtx = document.getElementById('genderChart').getContext('2d');
            new Chart(genderCtx, {
                type: 'pie',
                data: {
                    labels: ['Male', 'Female'],
                    datasets: [{
                        data: [data.maleUsers, data.femaleUsers],
                        backgroundColor: ['#ff6384', '#36a2eb']
                    }]
                }
            });

            const verificationCtx = document.getElementById('verificationChart').getContext('2d');
            new Chart(verificationCtx, {
                type: 'pie',
                data: {
                    labels: ['Verified', 'Unverified'],
                    datasets: [{
                        data: [data.verifiedUsers, data.unverifiedUsers],
                        backgroundColor: ['#4caf50', '#f44336']
                    }]
                }
            });
        });
});
