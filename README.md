# 企业资产管理系统 (Asset Management System)

基于 ThinkPHP 6.1 + LayUI 的企业级资产管理系统，支持资产全生命周期管理、RBAC权限控制、数据可视化分析。

## 🚀 功能特性

- **仪表盘**: 资产概览、部门占比、状态分布、增量趋势等数据可视化 (ECharts)。
- **资产管理**: 资产入库、编辑、删除、分配、借用、归还、收回全流程。
- **基础数据**: 资产类型、品牌、位置、状态等字典数据管理。
- **组织架构**: 多层级部门管理、用户管理。
- **权限控制**: 基于角色的访问控制 (RBAC)，支持按钮级权限和数据范围过滤。
- **个人中心**: 员工查看名下资产、个人信息维护。
- **系统记录**: 关键操作日志记录与查询。

## 🛠 技术栈

- **后端**: ThinkPHP 6.1, PHP 8.1
- **前端**: LayUI 2.13, ECharts, jQuery
- **数据库**: MySQL 8.0
- **部署**: Docker + Docker Compose (Nginx + PHP-FPM + MySQL)

## 📦 快速开始

### 1. 环境要求
- Docker Desktop (或 Docker Engine + Compose)
- Git

### 2. 启动项目
```bash
# 1. 克隆项目 (假设已下载)
cd 926

# 2. 启动容器
docker compose up -d --build

# 3. 初始化数据库 (首次启动需要)
# 进入后端容器
docker exec -it asset_backend sh

# 执行迁移和种子数据
php think migrate:run
php think seed:run

# 退出容器
exit
```

### 3. 访问系统
- 访问地址: `http://localhost:8926`
- 默认账号: `admin`
- 默认密码: `123456`

## 📂 目录结构
```
926/
├── backend/            # ThinkPHP后端源码
│   ├── app/            # 业务逻辑 (Controller, Service, Model)
│   ├── view/           # LayUI视图模板
│   ├── route/          # 路由配置
│   ├── database/       # 数据库迁移与种子
│   └── ...
├── docker/             # Nginx/PHP配置
├── docker-compose.yml  # 容器编排
└── README.md           # 说明文档
```

## 📝 开发说明
- **后端API**: `backend/app/controller` 返回 JSON 格式数据。
- **前端页面**: `backend/view` 使用 LayUI 模板引擎。
- **中文编码**: 数据库及连接均配置为 `utf8mb4`，确保中文支持。

## 🧪 测试
请参考 `self_test_report.md` 进行功能自测。

## 📄 许可证
MIT License
