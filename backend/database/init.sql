SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- 1. 资产主表
-- ----------------------------
DROP TABLE IF EXISTS `asset_main`;
CREATE TABLE `asset_main` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `asset_no` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '资产编号',
  `asset_name` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '资产名称',
  `type_id` int(10) unsigned NOT NULL COMMENT '资产类型ID',
  `brand_id` int(10) unsigned DEFAULT NULL COMMENT '品牌ID',
  `model` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '型号',
  `serial_no` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '序列号',
  `location_id` int(10) unsigned DEFAULT NULL COMMENT '位置ID',
  `status_id` int(10) unsigned NOT NULL DEFAULT '1' COMMENT '状态ID',
  `department_id` int(10) unsigned DEFAULT NULL COMMENT '所属部门ID',
  `user_id` int(10) unsigned DEFAULT NULL COMMENT '使用人ID',
  `purchase_date` date DEFAULT NULL COMMENT '购买日期',
  `purchase_price` decimal(10,2) DEFAULT NULL COMMENT '购买价格',
  `warranty_expire` date DEFAULT NULL COMMENT '保修到期日',
  `remark` text COLLATE utf8mb4_unicode_ci COMMENT '备注',
  `create_time` datetime DEFAULT NULL COMMENT '创建时间',
  `update_time` datetime DEFAULT NULL COMMENT '更新时间',
  `delete_time` datetime DEFAULT NULL COMMENT '删除时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_asset_no` (`asset_no`),
  KEY `idx_asset_name` (`asset_name`),
  KEY `idx_type_id` (`type_id`),
  KEY `idx_brand_id` (`brand_id`),
  KEY `idx_serial_no` (`serial_no`),
  KEY `idx_location_id` (`location_id`),
  KEY `idx_status_id` (`status_id`),
  KEY `idx_department_id` (`department_id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_dept_status` (`department_id`,`status_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='资产主表';

-- ----------------------------
-- 2. 用户表
-- ----------------------------
DROP TABLE IF EXISTS `asset_user`;
CREATE TABLE `asset_user` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '账号',
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '密码',
  `realname` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '真实姓名',
  `department_id` int(10) unsigned DEFAULT NULL COMMENT '所属部门ID',
  `role_id` int(10) unsigned DEFAULT NULL COMMENT '角色ID',
  `mobile` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '手机号',
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '邮箱',
  `is_super` tinyint(1) NOT NULL DEFAULT '0' COMMENT '是否超级管理员',
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '状态(1启用0禁用)',
  `create_time` datetime DEFAULT NULL COMMENT '创建时间',
  `update_time` datetime DEFAULT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_username` (`username`),
  KEY `idx_department_id` (`department_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='用户表';

-- ----------------------------
-- 3. 部门表
-- ----------------------------
DROP TABLE IF EXISTS `asset_department`;
CREATE TABLE `asset_department` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `parent_id` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '父部门ID',
  `dept_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '部门名称',
  `sort` int(11) NOT NULL DEFAULT '0' COMMENT '排序',
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '状态',
  `create_time` datetime DEFAULT NULL COMMENT '创建时间',
  `update_time` datetime DEFAULT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `idx_parent_id` (`parent_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='部门表';

-- ----------------------------
-- 4. 角色表
-- ----------------------------
DROP TABLE IF EXISTS `asset_role`;
CREATE TABLE `asset_role` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `role_name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '角色名称',
  `role_code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '角色代码',
  `remark` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '备注',
  `create_time` datetime DEFAULT NULL COMMENT '创建时间',
  `update_time` datetime DEFAULT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_role_code` (`role_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='角色表';

-- ----------------------------
-- 5. 权限表
-- ----------------------------
DROP TABLE IF EXISTS `asset_permission`;
CREATE TABLE `asset_permission` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `parent_id` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '父权限ID',
  `permission_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '权限名称',
  `permission_code` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '权限代码',
  `permission_type` tinyint(1) NOT NULL DEFAULT '1' COMMENT '类型(1菜单2按钮)',
  `route` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '路由地址',
  `sort` int(11) NOT NULL DEFAULT '0' COMMENT '排序',
  `create_time` datetime DEFAULT NULL COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='权限表';

-- ----------------------------
-- 6. 角色权限关联表
-- ----------------------------
DROP TABLE IF EXISTS `asset_role_permission`;
CREATE TABLE `asset_role_permission` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `role_id` int(10) unsigned NOT NULL COMMENT '角色ID',
  `permission_id` int(10) unsigned NOT NULL COMMENT '权限ID',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_role_permission` (`role_id`,`permission_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='角色权限关联表';

-- ----------------------------
-- 7. 资产类型表
-- ----------------------------
DROP TABLE IF EXISTS `asset_type`;
CREATE TABLE `asset_type` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `type_name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '类型名称',
  `sort` int(11) NOT NULL DEFAULT '0' COMMENT '排序',
  `create_time` datetime DEFAULT NULL COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='资产类型表';

-- ----------------------------
-- 8. 资产品牌表
-- ----------------------------
DROP TABLE IF EXISTS `asset_brand`;
CREATE TABLE `asset_brand` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `brand_name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '品牌名称',
  `sort` int(11) NOT NULL DEFAULT '0' COMMENT '排序',
  `create_time` datetime DEFAULT NULL COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='资产品牌表';

-- ----------------------------
-- 9. 资产位置表
-- ----------------------------
DROP TABLE IF EXISTS `asset_location`;
CREATE TABLE `asset_location` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `parent_id` int(10) unsigned NOT NULL DEFAULT '0' COMMENT '父位置ID',
  `location_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '位置名称',
  `sort` int(11) NOT NULL DEFAULT '0' COMMENT '排序',
  `create_time` datetime DEFAULT NULL COMMENT '创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='资产位置表';

-- ----------------------------
-- 10. 资产状态表
-- ----------------------------
DROP TABLE IF EXISTS `asset_status`;
CREATE TABLE `asset_status` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `status_name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '状态名称',
  `status_code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '状态代码',
  `color` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'blue' COMMENT '显示颜色',
  `sort` int(11) NOT NULL DEFAULT '0' COMMENT '排序',
  `create_time` datetime DEFAULT NULL COMMENT '创建时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_status_code` (`status_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='资产状态表';

-- ----------------------------
-- 11. 资产借用表
-- ----------------------------
DROP TABLE IF EXISTS `asset_borrow`;
CREATE TABLE `asset_borrow` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `asset_id` int(10) unsigned NOT NULL COMMENT '资产ID',
  `borrower_id` int(10) unsigned NOT NULL COMMENT '借用人ID',
  `borrow_time` datetime NOT NULL COMMENT '借用时间',
  `expect_return_time` datetime NOT NULL COMMENT '预计归还时间',
  `actual_return_time` datetime DEFAULT NULL COMMENT '实际归还时间',
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '状态(1借用中2已归还)',
  `remark` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '备注',
  `create_time` datetime DEFAULT NULL COMMENT '创建时间',
  PRIMARY KEY (`id`),
  KEY `idx_asset_id` (`asset_id`),
  KEY `idx_borrower_id` (`borrower_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='资产借用表';

-- ----------------------------
-- 12. 操作日志表
-- ----------------------------
DROP TABLE IF EXISTS `asset_operation_log`;
CREATE TABLE `asset_operation_log` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `user_id` int(10) unsigned NOT NULL COMMENT '操作人ID',
  `operation_type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '操作类型',
  `operation_object` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '操作对象',
  `operation_result` tinyint(1) NOT NULL DEFAULT '1' COMMENT '操作结果(1成功0失败)',
  `before_data` text COLLATE utf8mb4_unicode_ci COMMENT '操作前数据快照',
  `after_data` text COLLATE utf8mb4_unicode_ci COMMENT '操作后数据快照',
  `ip_address` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'IP地址',
  `create_time` datetime DEFAULT NULL COMMENT '操作时间',
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_create_time` (`create_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='操作日志表';

-- ----------------------------
-- 13. 系统配置表
-- ----------------------------
DROP TABLE IF EXISTS `asset_system_config`;
CREATE TABLE `asset_system_config` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `config_key` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '配置键',
  `config_value` text COLLATE utf8mb4_unicode_ci COMMENT '配置值',
  `config_desc` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '配置描述',
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '状态',
  `create_time` datetime DEFAULT NULL COMMENT '创建时间',
  `update_time` datetime DEFAULT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_config_key` (`config_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='系统配置表';

-- ----------------------------
-- 14. 通知表
-- ----------------------------
DROP TABLE IF EXISTS `asset_notice`;
CREATE TABLE `asset_notice` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `user_id` int(10) unsigned NOT NULL COMMENT '接收人ID',
  `notice_type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '通知类型',
  `notice_title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '通知标题',
  `notice_content` text COLLATE utf8mb4_unicode_ci COMMENT '通知内容',
  `is_read` tinyint(1) NOT NULL DEFAULT '0' COMMENT '是否已读',
  `create_time` datetime DEFAULT NULL COMMENT '创建时间',
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_is_read` (`is_read`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='通知表';

-- ----------------------------
-- 初始化基础数据
-- ----------------------------

-- 部门数据
INSERT INTO `asset_department` VALUES (1, 0, '资产管理部', 1, 1, NOW(), NOW());
INSERT INTO `asset_department` VALUES (2, 0, '技术部', 2, 1, NOW(), NOW());
INSERT INTO `asset_department` VALUES (3, 0, '市场部', 3, 1, NOW(), NOW());
INSERT INTO `asset_department` VALUES (4, 0, '财务部', 4, 1, NOW(), NOW());
INSERT INTO `asset_department` VALUES (5, 2, '研发组', 1, 1, NOW(), NOW());
INSERT INTO `asset_department` VALUES (6, 2, '运维组', 2, 1, NOW(), NOW());

-- 角色数据
INSERT INTO `asset_role` VALUES (1, '系统管理员', 'system_admin', '拥有系统全部权限', NOW(), NOW());
INSERT INTO `asset_role` VALUES (2, '部门管理员', 'dept_admin', '管理本部门资产', NOW(), NOW());
INSERT INTO `asset_role` VALUES (3, '资产观察员', 'asset_viewer', '仅查看权限', NOW(), NOW());
INSERT INTO `asset_role` VALUES (4, '普通用户', 'normal_user', '查看本人资产', NOW(), NOW());

-- 用户数据 (密码: 123456 -> md5加密)
INSERT INTO `asset_user` VALUES (1, 'admin', 'e10adc3949ba59abbe56e057f20f883e', '系统管理员', 1, 1, '13800138000', 'admin@example.com', 1, 1, NOW(), NOW());
INSERT INTO `asset_user` VALUES (2, 'tech_admin', 'e10adc3949ba59abbe56e057f20f883e', '技术部经理', 2, 2, '13800138001', 'tech@example.com', 0, 1, NOW(), NOW());
INSERT INTO `asset_user` VALUES (3, 'market_admin', 'e10adc3949ba59abbe56e057f20f883e', '市场部经理', 3, 2, '13800138002', 'market@example.com', 0, 1, NOW(), NOW());
INSERT INTO `asset_user` VALUES (4, 'viewer', 'e10adc3949ba59abbe56e057f20f883e', '观察员', 1, 3, '13800138003', 'viewer@example.com', 0, 1, NOW(), NOW());
INSERT INTO `asset_user` VALUES (5, 'user1', 'e10adc3949ba59abbe56e057f20f883e', '张三', 2, 4, '13800138004', 'user1@example.com', 0, 1, NOW(), NOW());
INSERT INTO `asset_user` VALUES (6, 'user2', 'e10adc3949ba59abbe56e057f20f883e', '李四', 3, 4, '13800138005', 'user2@example.com', 0, 1, NOW(), NOW());

-- 资产类型数据
INSERT INTO `asset_type` VALUES (1, '电脑主机', 1, NOW());
INSERT INTO `asset_type` VALUES (2, '显示器', 2, NOW());
INSERT INTO `asset_type` VALUES (3, '笔记本', 3, NOW());
INSERT INTO `asset_type` VALUES (4, '服务器', 4, NOW());
INSERT INTO `asset_type` VALUES (5, '防火墙', 5, NOW());
INSERT INTO `asset_type` VALUES (6, '路由器', 6, NOW());
INSERT INTO `asset_type` VALUES (7, '交换机', 7, NOW());
INSERT INTO `asset_type` VALUES (8, '其他设备', 8, NOW());

-- 资产品牌数据
INSERT INTO `asset_brand` VALUES (1, '联想', 1, NOW());
INSERT INTO `asset_brand` VALUES (2, '戴尔', 2, NOW());
INSERT INTO `asset_brand` VALUES (3, '惠普', 3, NOW());
INSERT INTO `asset_brand` VALUES (4, '华为', 4, NOW());
INSERT INTO `asset_brand` VALUES (5, '思科', 5, NOW());
INSERT INTO `asset_brand` VALUES (6, '华三', 6, NOW());
INSERT INTO `asset_brand` VALUES (7, '苹果', 7, NOW());
INSERT INTO `asset_brand` VALUES (8, '其他品牌', 8, NOW());

-- 资产位置数据
INSERT INTO `asset_location` VALUES (1, 0, '总部大楼', 1, NOW());
INSERT INTO `asset_location` VALUES (2, 1, '1楼', 1, NOW());
INSERT INTO `asset_location` VALUES (3, 1, '2楼', 2, NOW());
INSERT INTO `asset_location` VALUES (4, 1, '3楼', 3, NOW());
INSERT INTO `asset_location` VALUES (5, 3, '技术部办公区', 1, NOW());
INSERT INTO `asset_location` VALUES (6, 3, '市场部办公区', 2, NOW());
INSERT INTO `asset_location` VALUES (7, 4, '机房', 1, NOW());

-- 资产状态数据
INSERT INTO `asset_status` VALUES (1, '闲置中', 'idle', 'green', 1, NOW());
INSERT INTO `asset_status` VALUES (2, '使用中', 'in_use', 'blue', 2, NOW());
INSERT INTO `asset_status` VALUES (3, '已借出', 'borrowed', 'orange', 3, NOW());
INSERT INTO `asset_status` VALUES (4, '维修中', 'repairing', 'red', 4, NOW());
INSERT INTO `asset_status` VALUES (5, '待报废', 'to_scrap', 'gray', 5, NOW());
INSERT INTO `asset_status` VALUES (6, '已报废', 'scrapped', 'black', 6, NOW());

-- 系统配置数据
INSERT INTO `asset_system_config` VALUES (1, 'asset_dept_id', '1', '资产管理部门ID', 1, NOW(), NOW());
INSERT INTO `asset_system_config` VALUES (2, 'borrow_remind_days', '3', '借用提醒阈值(天)', 1, NOW(), NOW());
INSERT INTO `asset_system_config` VALUES (3, 'log_retention_days', '90', '日志保留时长(天)', 1, NOW(), NOW());

SET FOREIGN_KEY_CHECKS = 1;
