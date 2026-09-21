Windows PowerShell
Copyright (C) Microsoft Corporation. All rights reserved.

PS C:\WINDOWS\System32> $headers = @{"Content-Type" = "application/json"}
PS C:\WINDOWS\System32> $body = '{"page_uniques": ["DellLatitude E5440Core i3 (4)Ram128 SSD", "LenovoG50-30Pentium N3540Ram500 HDD"]}'
PS C:\WINDOWS\System32> $r = Invoke-RestMethod -Uri "https://hamrahstock.com/torob-api.php" -Method Post -Headers $headers -Body $body
PS C:\WINDOWS\System32>
PS C:\WINDOWS\System32> $r.products | ForEach-Object {
>>     Write-Host "`n▶ $($_.title)"
>>     Write-Host "  مدل: $($_.spec.'مدل')"
>>     Write-Host "  مدل دستگاه: $($_.spec.'مدل دستگاه')"
>>     Write-Host "  پردازنده: $($_.spec.'پردازنده')"
>>     Write-Host "  مدل پردازنده: $($_.spec.'مدل پردازنده')"
>>     Write-Host "  CPU Model: $($_.spec.'CPU Model')"
>> }

▶ Dell Latitude E5440 Core i3 (4) Ram 128 SSD inch
  مدل: Latitude E5440
  مدل دستگاه: Latitude E5440
  پردازنده: Core i3
  مدل پردازنده: Core i3 4th Generation
  CPU Model: Core i3 4th Generation

▶ Lenovo G50-30 Pentium N3540 Ram 500 HDD inch
  مدل: G50-30
  مدل دستگاه: G50-30
  پردازنده: Pentium
  مدل پردازنده: N3540
  CPU Model: N3540
PS C:\WINDOWS\System32>