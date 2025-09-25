<?php
// 测试 SMTP 认证配置

echo "SMTP 认证测试说明\n";
echo "==================\n\n";

echo "对于 163 和 126 邮箱，SMTP 认证需要使用授权码而不是邮箱密码。\n\n";

echo "解决 SMTP 535 认证失败错误的步骤：\n";
echo "1. 登录到您的 163 或 126 邮箱网页版\n";
echo "2. 进入「设置」->「POP3/SMTP/IMAP」\n";
echo "3. 开启 SMTP 服务（如果尚未开启）\n";
echo "4. 获取授权码（不是邮箱登录密码）\n";
echo "5. 在 Roundcube 中使用此授权码作为密码登录\n\n";

echo "配置检查:\n";
echo "- SMTP 服务器: ssl://smtp.163.com:465 或 ssl://smtp.126.com:465\n";
echo "- 认证方式: LOGIN\n";
echo "- 用户名: 完整邮箱地址\n";
echo "- 密码: 授权码（不是邮箱密码）\n\n";

echo "更多信息请参考用户手册中的「163/126 邮箱发送邮件特殊说明」部分。\n";
?>