(function() {
    document.addEventListener("DOMContentLoaded", function() {
        
        // 1. Core verification check function
        function checkRejectionComment() {
            var opField = document.getElementById('my_operation');
            var commentField = document.getElementById('comment');
            
            if (opField && opField.value === 'do_reject') {
                var val = commentField ? commentField.value.trim() : '';
                
                if (val.length === 0) {
                    if (commentField) {
                        commentField.style.setProperty('border', '2px solid #dc3545', 'important');
                        commentField.style.setProperty('background-color', '#fff5f5', 'important');
                        commentField.style.setProperty('box-shadow', '0 0 0 0.2rem rgba(220, 53, 69, 0.25)', 'important');
                        commentField.focus();
                    }

                    var mandatoryDiv = document.getElementById('comment_mandatory');
                    if (mandatoryDiv) {
                        mandatoryDiv.style.setProperty('display', 'block', 'important');
                        mandatoryDiv.style.setProperty('color', '#721c24', 'important');
                        mandatoryDiv.style.setProperty('background-color', '#f8d7da', 'important');
                        mandatoryDiv.style.setProperty('border-color', '#f5c6cb', 'important');
                    }

                    return false; 
                }
            }
            return true; 
        }

        // 2. Intercept Standard Form Submissions (Normal Clicks)
        document.addEventListener('submit', function(e) {
            if (e.target && e.target.id === 'form_approve') {
                if (!checkRejectionComment()) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    return false;
                }
            }
        }, true);

        // 3. Intercept Programmatic Submissions (iTop's jQuery/AJAX submissions)
        var nativeSubmit = HTMLFormElement.prototype.submit;
        HTMLFormElement.prototype.submit = function() {
            if (this.id === 'form_approve') {
                if (!checkRejectionComment()) {
                    return; 
                }
            }
            nativeSubmit.apply(this, arguments); 
        };

        // 4. Clean up warning colors automatically as the user types
        document.addEventListener('input', function(e) {
            if (e.target && e.target.id === 'comment') {
                if (e.target.value.trim().length > 0) {
                    e.target.style.removeProperty('border');
                    e.target.style.removeProperty('background-color');
                    e.target.style.removeProperty('box-shadow');
                    var mandatoryDiv = document.getElementById('comment_mandatory');
                    if (mandatoryDiv) mandatoryDiv.style.setProperty('display', 'none', 'important');
                }
            }
        }, true);

        // 5. Ensure the Reject button remains clickable so our code can watch the submission
        function keepButtonEnabled() {
            var rejectionBtn = document.getElementById('rejection-button');
            if (rejectionBtn && rejectionBtn.hasAttribute('disabled')) {
                rejectionBtn.removeAttribute('disabled');
            }
        }
        var observer = new MutationObserver(keepButtonEnabled);
        observer.observe(document.body, { childList: true, subtree: true });
    });
})();
