<?php
echo "<h3>Comandos Básicos nos Terminais:</h3>";

echo "<strong>Listar arquivos:</strong><br>";
echo "CMD: dir<br>";
echo "PowerShell: ls<br>";
echo "Git Bash: ls<br><br>";

echo "<strong>Mudar de diretório:</strong><br>";
echo "CMD: cd nome_da_pasta<br>";
echo "PowerShell: cd nome_da_pasta<br>";
echo "Git Bash: cd nome_da_pasta<br><br>";

echo "<strong>Voltar um diretório:</strong><br>";
echo "CMD: cd ..<br>";
echo "PowerShell: cd ..<br>";
echo "Git Bash: cd ..<br><br>";

echo "<strong>Limpar a tela:</strong><br>";
echo "CMD: cls<br>";
echo "PowerShell: Clear-Host (ou cls)<br>";
echo "Git Bash: clear<br><br>";

echo "<strong>Criar pasta:</strong><br>";
echo "CMD: mkdir nome_da_pasta<br>";
echo "PowerShell: mkdir nome_da_pasta<br>";
echo "Git Bash: mkdir nome_da_pasta<br><br>";

echo "<strong>Remover pasta:</strong><br>";
echo "CMD: rmdir nome_da_pasta<br>";
echo "PowerShell: Remove-Item nome_da_pasta -Recurse<br>";
echo "Git Bash: rm -r nome_da_pasta<br><br>";

echo "<strong>Ver conteúdo de um arquivo:</strong><br>";
echo "CMD: type nome_do_arquivo.txt<br>";
echo "PowerShell: Get-Content nome_do_arquivo.txt<br>";
echo "Git Bash: cat nome_do_arquivo.txt<br><br>";

echo "<strong>Sair do terminal:</strong><br>";
echo "CMD: exit<br>";
echo "PowerShell: exit<br>";
echo "Git Bash: exit<br><br>";

echo "<strong>Ver endereço IP da máquina:</strong><br>";
echo "CMD: ipconfig<br>";
echo "PowerShell: ipconfig<br>";
echo "Git Bash: ifconfig (ou ip a)<br><br>";

echo "<strong>Ver processos em execução:</strong><br>";
echo "CMD: tasklist<br>";
echo "PowerShell: Get-Process<br>";
echo "Git Bash: ps aux<br><br>";

echo "<strong>Finalizar processo:</strong><br>";
echo "CMD: taskkill /PID número_do_PID /F<br>";
echo "PowerShell: Stop-Process -Id número_do_PID<br>";
echo "Git Bash: kill número_do_PID<br><br>";

echo "<strong>Renomear arquivos ou pastas:</strong><br>";
echo "CMD: ren antigo.txt novo.txt<br>";
echo "PowerShell: Rename-Item antigo.txt novo.txt<br>";
echo "Git Bash: mv antigo.txt novo.txt<br><br>";

echo "<strong>Copiar arquivos:</strong><br>";
echo "CMD: copy arquivo.txt destino\\<br>";
echo "PowerShell: Copy-Item arquivo.txt -Destination caminho\\<br>";
echo "Git Bash: cp arquivo.txt destino/<br><br>";

echo "<strong>Apagar arquivos:</strong><br>";
echo "CMD: del arquivo.txt<br>";
echo "PowerShell: Remove-Item arquivo.txt<br>";
echo "Git Bash: rm arquivo.txt<br><br>";

echo "<strong>Ver diretório atual:</strong><br>";
echo "CMD: cd<br>";
echo "PowerShell: Get-Location<br>";
echo "Git Bash: pwd<br><br>";

echo "<strong>Histórico de comandos:</strong><br>";
echo "CMD: (não possui por padrão)<br>";
echo "PowerShell: Get-History<br>";
echo "Git Bash: history<br><br>";

echo "<strong>Executar um script PHP:</strong><br>";
echo "CMD: php arquivo.php<br>";
echo "PowerShell: php arquivo.php<br>";
echo "Git Bash: php arquivo.php<br><br>";

echo "<strong>Verificar versão do PHP instalada:</strong><br>";
echo "CMD: php -v<br>";
echo "PowerShell: php -v<br>";
echo "Git Bash: php -v<br><br>";

echo "<strong>Ver variáveis de ambiente:</strong><br>";
echo "CMD: set<br>";
echo "PowerShell: Get-ChildItem Env:<br>";
echo "Git Bash: printenv<br><br>";

echo "<strong>Redirecionar saída para um arquivo:</strong><br>";
echo "CMD: comando > saida.txt<br>";
echo "PowerShell: comando > saida.txt<br>";
echo "Git Bash: comando > saida.txt<br><br>";

echo "<strong>Executar múltiplos comandos:</strong><br>";
echo "CMD: comando1 && comando2<br>";
echo "PowerShell: comando1; comando2<br>";
echo "Git Bash: comando1 && comando2<br><br>";

echo "<strong>Pesquisar dentro de arquivos:</strong><br>";
echo "CMD: find \"texto\" arquivo.txt<br>";
echo "PowerShell: Select-String -Path arquivo.txt -Pattern \"texto\"<br>";
echo "Git Bash: grep 'texto' arquivo.txt<br><br>";

echo "<strong>Contar linhas de um arquivo:</strong><br>";
echo "CMD: find /c /v \"\" arquivo.txt<br>";
echo "PowerShell: (Get-Content arquivo.txt).Count<br>";
echo "Git Bash: wc -l arquivo.txt<br><br>";

echo "<strong>Comparar dois arquivos:</strong><br>";
echo "CMD: fc arquivo1.txt arquivo2.txt<br>";
echo "PowerShell: Compare-Object (Get-Content arquivo1.txt) (Get-Content arquivo2.txt)<br>";
echo "Git Bash: diff arquivo1.txt arquivo2.txt<br><br>";

echo "<strong>Testar conexão com um site (ping):</strong><br>";
echo "CMD: ping www.google.com<br>";
echo "PowerShell: Test-Connection www.google.com<br>";
echo "Git Bash: ping www.google.com<br><br>";

echo "<strong>Baixar arquivo da internet:</strong><br>";
echo "CMD: (não há comando nativo — usar PowerShell ou curl externo)<br>";
echo "PowerShell: Invoke-WebRequest -Uri 'url' -OutFile 'arquivo.ext'<br>";
echo "Git Bash: curl -O url<br><br>";

echo "<strong>Criar alias (atalho de comando):</strong><br>";
echo "CMD: (não é suportado nativamente)<br>";
echo "PowerShell: Set-Alias np notepad<br>";
echo "Git Bash: alias gs='git status'<br><br>";

echo "<strong>Mostrar todos os serviços ativos:</strong><br>";
echo "CMD: net start<br>";
echo "PowerShell: Get-Service | Where-Object {\$_.Status -eq 'Running'}<br>";
echo "Git Bash: systemctl list-units --type=service --state=running<br><br>";

echo "<strong>Executar script .sh ou .ps1:</strong><br>";
echo "CMD: (não executa .sh nem .ps1 diretamente)<br>";
echo "PowerShell: ./script.ps1<br>";
echo "Git Bash: ./script.sh<br><br>";

echo "<strong>Mostrar usuários da máquina:</strong><br>";
echo "CMD: net user<br>";
echo "PowerShell: Get-LocalUser<br>";
echo "Git Bash: cut -d: -f1 /etc/passwd<br><br>";

echo "<strong>Exibir espaço em disco:</strong><br>";
echo "CMD: wmic logicaldisk get size,freespace,caption<br>";
echo "PowerShell: Get-PSDrive<br>";
echo "Git Bash: df -h<br><br>";

echo "<strong>Executar programa ou aplicativo:</strong><br>";
echo "CMD: start nome_programa<br>";
echo "PowerShell: Start-Process nome_programa<br>";
echo "Git Bash: nome_programa &<br><br>";

echo "<strong>Abrir um arquivo com programa padrão:</strong><br>";
echo "CMD: start arquivo.txt<br>";
echo "PowerShell: Invoke-Item arquivo.txt<br>";
echo "Git Bash: xdg-open arquivo.txt<br><br>";

echo "<strong>Ver uso de memória:</strong><br>";
echo "CMD: systeminfo | find \"Total Physical Memory\"<br>";
echo "PowerShell: Get-ComputerInfo | Select-Object TotalPhysicalMemory<br>";
echo "Git Bash: free -h<br><br>";

echo "<strong>Alterar permissões de arquivos:</strong><br>";
echo "CMD: (não disponível)<br>";
echo "PowerShell: (não utilizado para permissões Unix)<br>";
echo "Git Bash: chmod 755 arquivo.sh<br><br>";

echo "<strong>Alterar proprietário de arquivo:</strong><br>";
echo "CMD: (não disponível nativamente)<br>";
echo "PowerShell: (uso avançado com takeown/icacls)<br>";
echo "Git Bash: chown usuario arquivo.txt<br><br>";

echo "<strong>Listar conteúdo de pastas com detalhes:</strong><br>";
echo "CMD: dir /q<br>";
echo "PowerShell: Get-ChildItem | Format-List<br>";
echo "Git Bash: ls -la<br><br>";

echo "<strong>Monitorar tráfego de rede (avançado):</strong><br>";
echo "CMD: netstat -an<br>";
echo "PowerShell: Get-NetTCPConnection<br>";
echo "Git Bash: netstat -tulnp<br><br>";

echo "<strong>Criar múltiplas pastas de uma vez:</strong><br>";
echo "CMD: mkdir pasta1 pasta2 pasta3<br>";
echo "PowerShell: mkdir pasta1, pasta2, pasta3<br>";
echo "Git Bash: mkdir pasta1 pasta2 pasta3<br><br>";

echo "<strong>Ver UUID do sistema/disco (identificador único):</strong><br>";
echo "CMD: wmic csproduct get UUID<br>";
echo "PowerShell: Get-WmiObject Win32_ComputerSystemProduct | Select-Object UUID<br>";
echo "Git Bash: sudo blkid<br><br>";

echo "<strong>Ver ambiente de sistema operacional:</strong><br>";
echo "CMD: ver<br>";
echo "PowerShell: [System.Environment]::OSVersion<br>";
echo "Git Bash: uname -a<br><br>";

echo "<strong>Compactar arquivos em ZIP:</strong><br>";
echo "CMD: powershell Compress-Archive -Path arquivo.txt -DestinationPath arquivo.zip<br>";
echo "PowerShell: Compress-Archive -Path arquivo.txt -DestinationPath arquivo.zip<br>";
echo "Git Bash: zip arquivo.zip arquivo.txt<br><br>";

echo "<strong>Descompactar arquivos ZIP:</strong><br>";
echo "CMD: powershell Expand-Archive -Path arquivo.zip -DestinationPath pasta/<br>";
echo "PowerShell: Expand-Archive -Path arquivo.zip -DestinationPath pasta/<br>";
echo "Git Bash: unzip arquivo.zip<br><br>";

echo "<strong>Ver ou definir variáveis de ambiente:</strong><br>";
echo "CMD: set VARIAVEL=valor<br>";
echo "PowerShell: \$env:VARIAVEL = 'valor'<br>";
echo "Git Bash: export VARIAVEL=valor<br><br>";

echo "<strong>Criar tarefas agendadas:</strong><br>";
echo "CMD: schtasks /create /sc daily /tn \"MinhaTarefa\" /tr \"c:\\script.bat\" /st 12:00<br>";
echo "PowerShell: Register-ScheduledTask (com parâmetros)<br>";
echo "Git Bash: crontab -e<br><br>";

echo "<strong>Listar portas em uso:</strong><br>";
echo "CMD: netstat -a -n -o<br>";
echo "PowerShell: Get-NetTCPConnection<br>";
echo "Git Bash: netstat -tulpn<br><br>";

echo "<strong>Verificar se uma porta está aberta:</strong><br>";
echo "CMD: telnet localhost 80<br>";
echo "PowerShell: Test-NetConnection -ComputerName localhost -Port 80<br>";
echo "Git Bash: nc -zv localhost 80<br><br>";

echo "<strong>Ver endereço MAC da máquina:</strong><br>";
echo "CMD: getmac<br>";
echo "PowerShell: Get-NetAdapter | Select MacAddress<br>";
echo "Git Bash: ip link show | grep ether<br><br>";

echo "<strong>Ver o caminho completo do PHP:</strong><br>";
echo "CMD: where php<br>";
echo "PowerShell: Get-Command php<br>";
echo "Git Bash: which php<br><br>";

echo "<strong>Ver informações do sistema:</strong><br>";
echo "CMD: systeminfo<br>";
echo "PowerShell: Get-ComputerInfo<br>";
echo "Git Bash: uname -a && lsb_release -a<br><br>";

echo "<strong>Buscar arquivos recursivamente por nome:</strong><br>";
echo "CMD: dir /s /b *nome_do_arquivo*<br>";
echo "PowerShell: Get-ChildItem -Recurse -Filter *nome*<br>";
echo "Git Bash: find . -name '*nome*'<br><br>";
?>
