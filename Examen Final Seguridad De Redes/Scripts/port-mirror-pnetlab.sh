#!/bin/bash
# Duplicación de tráfico (Port Mirroring) en PNETLab de eth2 (Servidor Web) hacia eth6 (Kali Linux)
tc qdisc add dev eth2 handle ffff: ingress
tc filter add dev eth2 parent ffff: protocol all u32 match u32 0 0 action mirred egress mirror dev eth6
tc qdisc replace dev eth2 handle 1: root prio
tc filter add dev eth2 parent 1: protocol all u32 match u32 0 0 action mirred egress mirror dev eth6
