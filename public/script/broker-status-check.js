// Broker status check that runs daily at 23:59 IST
document.addEventListener('DOMContentLoaded', function() {
    // Check if we need to run status check
    const lastRunKey = 'brokerStatusLastRun';
    const lastRun = localStorage.getItem(lastRunKey);
    
    // Get current time in IST (UTC+5:30)
    const now = new Date();
    const nowUTC = now.getTime() + (now.getTimezoneOffset() * 60000);
    const nowIST = new Date(nowUTC + (5.5 * 60 * 60000));
    
    console.log('Broker status checker initialized');
    console.log('Local time:', now.toLocaleString());
    console.log('IST time:', nowIST.toLocaleString('en-IN', { timeZone: 'Asia/Kolkata' }));
    
    // Check if we haven't run today or it's time to run
    const shouldRun = !lastRun || 
                     new Date(parseInt(lastRun)).toDateString() !== nowIST.toDateString() ||
                     (nowIST.getHours() === 23 && nowIST.getMinutes() >= 59);
    
    console.log('Should run check:', shouldRun);
    
    if (shouldRun) {
        // Check if it's after 23:59 IST
        const currentHourIST = nowIST.getHours();
        const currentMinuteIST = nowIST.getMinutes();
        
        console.log('Current IST time:', currentHourIST + ':' + currentMinuteIST);
        
        if (currentHourIST === 23 && currentMinuteIST >= 59) {
            console.log('Running broker status check now (23:59+ IST)');
            runBrokerStatusCheck();
        } else {
            // Calculate time until 23:59 IST
            const targetTimeIST = new Date(nowIST);
            targetTimeIST.setHours(23, 37, 0, 0);
            
            // Convert back to local time for setTimeout
            const targetTimeLocal = new Date(targetTimeIST.getTime() - (5.5 * 60 * 60000) - (now.getTimezoneOffset() * 60000));
            const timeUntilTarget = targetTimeLocal - now;
            
            console.log('Scheduling broker status check for 23:59 IST');
            console.log('Which is local time:', targetTimeLocal.toLocaleString());
            
            // If it's already past 23:59 IST today, schedule for tomorrow
            if (timeUntilTarget < 0) {
                const timeUntilTomorrow = timeUntilTarget + 24 * 60 * 60 * 1000;
                console.log('Past 23:59 IST, scheduling for tomorrow');
                setTimeout(runBrokerStatusCheck, timeUntilTomorrow);
            } else {
                setTimeout(runBrokerStatusCheck, timeUntilTarget);
            }
        }
    }
    
    function runBrokerStatusCheck() {
        console.log('Running broker status check at', new Date().toLocaleString('en-IN', { timeZone: 'Asia/Kolkata' }), 'IST');
        
        // Get CSRF token safely
        const csrfMetaTag = document.querySelector('meta[name="csrf-token"]');
        const csrfToken = csrfMetaTag ? csrfMetaTag.getAttribute('content') : '';
        
        // If we can't find CSRF token, try to get it from the forms
        if (!csrfToken) {
            const csrfInput = document.querySelector('input[name="_token"]');
            if (csrfInput) {
                csrfToken = csrfInput.value;
            }
        }
        
        // If still no token, log error and abort
        if (!csrfToken) {
            console.error('CSRF token not found. Cannot make secure request.');
            showNotification('Error: CSRF token missing. Cannot check broker status.', 'danger');
            return;
        }
        
        fetch('/broker-status-check', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(response => {
            console.log('Response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Broker status check result:', data);
            
            // Show notification if any brokers were updated
            if (data.success && data.updated_count > 0) {
                showNotification(`${data.updated_count} brokers marked as inactive due to inactivity`);
            } else if (data.success) {
                showNotification('No brokers needed status updates.', 'info');
            }
            
            // Store the last run time
            localStorage.setItem(lastRunKey, Date.now().toString());
            console.log('Status check completed at:', new Date().toLocaleString('en-IN', { timeZone: 'Asia/Kolkata' }), 'IST');
        })
        .catch(error => {
            console.error('Error running broker status check:', error);
            showNotification('Error checking broker status. See console for details.', 'danger');
        });
    }
    
    function showNotification(message, type = 'info') {
        // Remove any existing notifications
        document.querySelectorAll('.broker-status-notification').forEach(el => el.remove());
        
        // Create a notification element
        const notification = document.createElement('div');
        notification.className = `alert alert-${type} alert-dismissible fade show position-fixed broker-status-notification`;
        notification.style.cssText = 'top: 20px; right: 20px; z-index: 1050; min-width: 300px;';
        
        let icon = 'fa-info-circle';
        if (type === 'danger') icon = 'fa-exclamation-circle';
        if (type === 'success') icon = 'fa-check-circle';
        
        notification.innerHTML = `
            <i class="fas ${icon} me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        `;
        
        // Add to page
        document.body.appendChild(notification);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 5000);
    }
    
    // For testing: add a manual trigger button
    // if (window.location.href.includes('broker')) {
    //     // Remove any existing test buttons
    //     document.querySelectorAll('.test-status-button').forEach(el => el.remove());
        
    //     const testButton = document.createElement('button');
    //     testButton.className = 'btn btn-sm btn-warning position-fixed test-status-button';
    //     testButton.style.cssText = 'bottom: 20px; right: 20px; z-index: 1050;';
    //     testButton.innerHTML = '<i class="fas fa-bolt"></i> Test Status Check';
    //     testButton.onclick = runBrokerStatusCheck;
    //     document.body.appendChild(testButton);
    // }
});