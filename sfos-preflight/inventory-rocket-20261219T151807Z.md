# Software Factory OS - Phase 00 preflight inventory

- Generated (UTC): 20261219T151807Z
- Host: rocket
- Script: preflight.sh 1.0.0 (read-only)
- Run as root: yes
- Egress check requested: yes
- JSON backend: jq
- Expected profile: Ryzen 7 5700X, 8 cores / 16 threads, ASUS TUF GAMING B550M-PLUS, 32 GB RAM, RTX 3060 12 GB

Statuses: OK, WARN, FAIL, MISSING_TOOL (install the tool to learn more), NEEDS_ROOT (re-run with sudo), NOT_APPLICABLE (cannot apply or cannot be read here). A value that could not be read is reported as such, never guessed.
Serial numbers, UUIDs, MAC addresses (OUI kept) and token-like strings are masked. Host names, IPs and user names are NOT masked: review before sharing.

## Summary

| Section | Status | Finding |
| --- | --- | --- |
| OS | OK | os-release: Ubuntu 24.04.5 LTS |
| CPU | WARN | virtualization: no svm/vmx flag: SVM disabled in BIOS or hidden by a hypervisor |
| Board/BIOS | OK | dmidecode: available |
| RAM | OK | ram-total: 31.3 GiB usable (expected 32 GB +/- 2) |
| IOMMU | OK | kernel-cmdline: BOOT_IMAGE=/vmlinuz-7.0.0-44-generic root=/dev/mapper/ubuntu--vg-ubuntu--lv ro (no explicit... |
| GPU | MISSING_TOOL | nvidia-smi: nvidia-smi not found (NVIDIA driver not installed, or no NVIDIA GPU) |
| Storage | MISSING_TOOL | smart:/dev/nvme0n1: neither nvme-cli nor smartmontools installed |
| Temperatures | MISSING_TOOL | sensors: lm-sensors not installed; using /sys/class/thermal and /sys/class/hwmon |
| Network | OK | interfaces: 2 interfaces (see details) |
| Listening services | OK | listeners: 8 sockets; ports on all interfaces: 22 22 |
| Firewall | WARN | ufw: ENABLED=no in ufw.conf, ufw.service active (live rules not queried) |
| Docker | MISSING_TOOL | docker-cli: docker not installed |
| Admin access | WARN | sshd-effective: PasswordAuthentication yes, PermitRootLogin without-password |
| Data to preserve | OK | mount-points: 3 real-filesystem mounts (list in details) |
| Power/boot | OK | firmware-mode: UEFI (/sys/firmware/efi exists) |

## OS

- **os-release**: `OK` - Ubuntu 24.04.5 LTS
- **kernel**: `OK` - 7.0.0-44-generic x86_64
- **uptime**: `OK` - 0d 0h 5m
- **timezone**: `OK` - Etc/UTC (from /etc/localtime or /etc/timezone)
- **ntp-sync**: `OK` - systemd-timesyncd synchronized marker present (/run/systemd/timesync/synchronized)
- **environment**: `OK` - no container/VM indicator found (systemd-detect-virt: none)

## CPU

- **cpu-model**: `OK` - AMD Ryzen 7 5700X 8-Core Processor
- **cpu-cores**: `OK` - 8 physical cores
- **cpu-threads**: `OK` - 16 threads (2 per core)
- **virtualization**: `WARN` - no svm/vmx flag: SVM disabled in BIOS or hidden by a hypervisor

## Board/BIOS

- **dmidecode**: `OK` - available
- **baseboard**: `OK` - ASUSTeK COMPUTER INC. / TUF GAMING B550M-PLUS (source: dmidecode)
- **bios**: `OK` - vendor=American Megatrends Inc. version=3645 date=09/10/2026 (source: dmidecode)

## RAM

- **ram-total**: `OK` - 31.3 GiB usable (expected 32 GB +/- 2)
- **swap**: `OK` - 8.0 GiB swap
- **dimm:DIMM_A2**: `OK` - size=16 GB speed=3200 MT/s configured=3200 MT/s maker=PUSKILL part=PSK-D4D22M3200BH-16G
- **dimm:DIMM_B2**: `OK` - size=16 GB speed=3200 MT/s configured=3200 MT/s maker=PUSKILL part=PSK-D4D22M3200BH-16G
- **dimm-speed**: `OK` - configured speed matches rated speed on all DIMMs
- **dimm-channels**: `OK` - 2 DIMMs populated

## IOMMU

- **kernel-cmdline**: `OK` - BOOT_IMAGE=/vmlinuz-7.0.0-44-generic root=/dev/mapper/ubuntu--vg-ubuntu--lv ro (no explicit iommu= option; kernel default applies)
- **iommu-groups**: `OK` - 20 groups present
- **dmesg-iommu**: `OK` - [    0.097461] AMD-Vi: Using global IVHD EFR:0x0, EFR2:0x0 ; [    0.518160] iommu: Default domain type: Translated ; [    0.518160] iommu: DMA domain TLB invalidation policy: lazy mode ; [    0.552489] pci 0000:00:00.2: AMD-Vi: IOMMU performance counters supported ; [    0.552563] pci 0000:00:01.0: Adding to iommu group 0 ; [    0.552583] pci 0000:00:01.2: Adding to iommu group 1 ; [    0.552608] pci 0000:00:02.0: Adding to iommu group 2 ; [    0.552639] pci 0000:00:03.0: Adding to iommu group 3 ; [    0.552658] pci 0000:00:03.1: Adding to iommu group 4 ; [    0.552681] pci 0000:00:04.0: Addin ...[truncated]

## GPU

- **lspci-gpu**: `OK` - 07:00.0 VGA compatible controller [0300]: NVIDIA Corporation GA106 [GeForce RTX 3060 Lite Hash Rate] [10de:2504] (rev a1)
- **nvidia-smi**: `MISSING_TOOL` - nvidia-smi not found (NVIDIA driver not installed, or no NVIDIA GPU)
- **gpu-model**: `OK` - lspci names an RTX 3060-class device (driver absent, so variant unconfirmed)
- **gpu-vram**: `NOT_APPLICABLE` - VRAM needs a loaded NVIDIA driver and nvidia-smi. The RTX 3060 also exists as an 8 GB card; confirm 12 GB after the driver is installed

## Storage

- **lsblk**: `OK` - block devices listed (serial numbers deliberately not requested)

lsblk:

```text
NAME                        SIZE TYPE FSTYPE      MOUNTPOINTS MODEL
nvme0n1                   931.5G disk                         SanDisk SSD Plus 1TB A3N
nvme0n1p1                   1G part vfat        /boot/efi   
nvme0n1p2                   2G part ext4        /boot       
nvme0n1p3               928.5G part LVM2_member             
  ubuntu--vg-ubuntu--lv   700G lvm  ext4        /           
```


df -hT:

```text
Filesystem                        Type      Size  Used Avail Use% Mounted on
efivarfs                          efivarfs  128K   54K   70K  44% /sys/firmware/efi/efivars
/dev/mapper/ubuntu--vg-ubuntu--lv ext4      688G   11G  643G   2% /
/dev/nvme0n1p2                    ext4      2.0G  114M  1.7G   7% /boot
/dev/nvme0n1p1                    vfat      1.1G  6.2M  1.1G   1% /boot/efi
```

- **root-fs-usage**: `OK` - / is 2% used
- **smart:/dev/nvme0n1**: `MISSING_TOOL` - neither nvme-cli nor smartmontools installed

## Temperatures

- **sensors**: `MISSING_TOOL` - lm-sensors not installed; using /sys/class/thermal and /sys/class/hwmon

sysfs temperatures (C):

```text
hwmon:r8169_0_600:00/temp1_input 40.5
hwmon:nvme/Composite 37.9
hwmon:nvme/Sensor 1 45.9
hwmon:nvme/Sensor 2 37.9
hwmon:k10temp/Tctl 43.1
hwmon:k10temp/Tccd1 38.2
```

- **sysfs-temps**: `OK` - highest reading 45.9 C across 6 sensors

## Network

- **interfaces**: `OK` - 2 interfaces (see details)

ip -brief addr:

```text
lo               UNKNOWN        127.0.0.1/8 ::1/128 
enp6s0           UP             192.168.1.58/24 metric 100 2804:35e0:11a6:7a00:xxxx:xxxx:xxxx:xxxx/64 fe80::xxxx:xxxx:xxxx:xxxx/64 
```

- **default-route**: `OK` - default via 192.168.1.1 dev enp6s0 proto dhcp src 192.168.1.58 metric 100
- **ipv4-class**: `OK` - 192.168.1.58 is private (RFC1918): behind a router/NAT. This does NOT prove whether the ISP uses CGNAT; compare the router's WAN address with 100.64.0.0/10 in the router UI
- **dns-resolvers**: `OK` - 127.0.0.53  (from /etc/resolv.conf; 127.0.0.53 means systemd-resolved stub)
- **ipv6**: `OK` - 1 global IPv6 address(es)
- **egress**: `OK` - HTTPS reachable, HTTP 200 in 68 ms (response body discarded; public IP not recorded)

## Listening services


/proc/net/{tcp,tcp6,udp,udp6} (listening sockets, no process names; ss not used because inet_diag/tcp_diag/udp_diag are not loaded or ss is missing):

```text
Netid State Recv-Q Send-Q Local-Address:Port Peer-Address:Port
tcp LISTEN 0 0 127.0.0.54:53 *:*
tcp LISTEN 0 0 0.0.0.0:22 *:*
tcp LISTEN 0 0 127.0.0.53:53 *:*
tcp LISTEN 0 0 [::]:22 *:*
udp UNCONN 0 0 127.0.0.54:53 *:*
udp UNCONN 0 0 127.0.0.53:53 *:*
udp UNCONN 0 0 192.168.1.58:68 *:*
udp UNCONN 0 0 [fe80:0:0:0:xxxx:xxxx:xxxx:xxxx]:546 *:*
```

- **listeners**: `OK` - 8 sockets; ports on all interfaces: 22 22
- **process-names**: `NOT_APPLICABLE` - not collected: read from /proc/net without ss (sock_diag modules not loaded)

running systemd services:

```text
cron.service
dbus.service
getty@tty1.service
ModemManager.service
multipathd.service
packagekit.service
polkit.service
rsyslog.service
ssh.service
systemd-journald.service
systemd-logind.service
systemd-networkd.service
systemd-resolved.service
systemd-timesyncd.service
systemd-udevd.service
udisks2.service
unattended-upgrades.service
user@1000.service
```

- **systemd-services**: `OK` - 18 running services (list in details)

## Firewall

- **ufw**: `WARN` - ENABLED=no in ufw.conf, ufw.service active (live rules not queried)
- **nftables**: `OK` - 0 tables, 0 chains (counts only; ruleset not dumped)
- **iptables-legacy**: `OK` - binary present; legacy tables already instantiated: none (rules not listed: listing them would load kernel modules)
- **iptables-backend**: `OK` - iptables v1.8.10 (nf_tables)

> NOTE: Docker-published ports (-p / ports:) are inserted into the nat/FORWARD chains ahead of UFW rules, so they bypass UFW. A UFW 'active' status alone is NOT evidence that a container port is closed; check the Docker section and the real listeners.

## Docker

- **docker-cli**: `MISSING_TOOL` - docker not installed
- **docker-group**: `NOT_APPLICABLE` - no docker group
- **nvidia-container-toolkit**: `MISSING_TOOL` - nvidia-ctk not found

## Admin access

- **sshd-installed**: `OK` - installed
- **sshd-running**: `OK` - active
- **sshd-effective**: `WARN` - PasswordAuthentication yes, PermitRootLogin without-password
- **login-users**: `OK` - bonjorno(uid=1000,shell=/bin/bash,ssh_ids=2) (ssh_ids = number of authorized SSH public keys; their contents are never read or printed)
- **extra-uid0**: `OK` - only root has UID 0
- **group:sudo**: `OK` - bonjorno

## Data to preserve

- **mount-points**: `OK` - 3 real-filesystem mounts (list in details)

mount points (target (fstype) source):

```text
/ (ext4) /dev/mapper/ubuntu--vg-ubuntu--lv
/boot (ext4) /dev/nvme0n1p2
/boot/efi (vfat) /dev/nvme0n1p1
```

- **dirs:/home**: `OK` - 1 top-level directories (sizes in details)

top-level directories of /home:

```text
2.3M /home/bonjorno
```

- **dirs:/srv**: `OK` - 1 top-level directories (sizes in details)

top-level directories of /srv:

```text
9.1M /srv/software-factory
```

- **dirs:/opt**: `OK` - no sub-directories
- **dirs:/var/lib/docker**: `NOT_APPLICABLE` - does not exist

> NOTE: Top-level directory names only; nothing deeper is listed. The owner decides what must be preserved before any reinstall.

## Power/boot

- **firmware-mode**: `OK` - UEFI (/sys/firmware/efi exists)
- **bootloader**: `OK` - GRUB
- **secure-boot**: `OK` - SecureBoot disabled (when enabled, NVIDIA DKMS modules need MOK enrollment)
- **ac-power-loss**: `NOT_APPLICABLE` - cannot be read from the OS

> NOTE: Set 'Restore AC Power Loss = Power On' in the ASUS BIOS (usually under Advanced > APM Configuration) so the server returns after a power cut. This script cannot read it; verify it by hand.
