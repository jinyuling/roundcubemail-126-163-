/**
 * 自动根据邮箱地址选择主机
 */
function autoSelectHost() {
    var userField = document.getElementById('rcmloginuser');
    var hostField = document.getElementById('rcmloginhost');
    
    if (!userField || !hostField) {
        return;
    }
    
    // 监听用户名字段的变化
    userField.addEventListener('input', function() {
        var email = this.value;
        if (email && email.indexOf('@') > 0) {
            var domain = email.split('@')[1].toLowerCase();
            
            // 根据域名自动选择主机
            if (domain === '163.com') {
                selectHostOption(hostField, 'imap.163.com');
            } else if (domain === '126.com') {
                selectHostOption(hostField, 'imap.126.com');
            }
        }
    });
    
    // 辅助函数：选择主机选项
    function selectHostOption(selectElement, value) {
        for (var i = 0; i < selectElement.options.length; i++) {
            if (selectElement.options[i].value === value) {
                selectElement.selectedIndex = i;
                break;
            }
        }
    }
}

// 页面加载完成后初始化
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', autoSelectHost);
} else {
    autoSelectHost();
}