#!/bin/bash

# 资产管理系统 API 测试脚本
# 测试所有核心接口功能

BASE_URL="http://localhost:8926"
COOKIE_FILE="/tmp/ams_test_cookies.txt"

# 颜色输出
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# 测试计数器
TOTAL_TESTS=0
PASSED_TESTS=0
FAILED_TESTS=0

# 测试结果函数
test_api() {
    local name=$1
    local method=$2
    local endpoint=$3
    local data=$4
    local expected_code=${5:-0}
    
    TOTAL_TESTS=$((TOTAL_TESTS + 1))
    
    echo -e "\n${YELLOW}[TEST $TOTAL_TESTS] $name${NC}"
    
    if [ "$method" = "GET" ]; then
        response=$(curl -s -b $COOKIE_FILE -c $COOKIE_FILE "$BASE_URL$endpoint")
    else
        response=$(curl -s -b $COOKIE_FILE -c $COOKIE_FILE -X $method \
            -H "Content-Type: application/x-www-form-urlencoded" \
            -d "$data" "$BASE_URL$endpoint")
    fi
    
    # 检查响应是否为JSON
    if echo "$response" | jq . >/dev/null 2>&1; then
        code=$(echo "$response" | jq -r '.code // "error"')
        msg=$(echo "$response" | jq -r '.msg // "无消息"')
        
        if [ "$code" = "$expected_code" ]; then
            echo -e "${GREEN}✓ PASS${NC} - Code: $code, Message: $msg"
            PASSED_TESTS=$((PASSED_TESTS + 1))
        else
            echo -e "${RED}✗ FAIL${NC} - Expected code: $expected_code, Got: $code"
            echo "Response: $response"
            FAILED_TESTS=$((FAILED_TESTS + 1))
        fi
    else
        echo -e "${RED}✗ FAIL${NC} - Invalid JSON response"
        echo "Response: ${response:0:200}..."
        FAILED_TESTS=$((FAILED_TESTS + 1))
    fi
}

# 清理旧的cookie
rm -f $COOKIE_FILE

echo "=========================================="
echo "  资产管理系统 API 自动化测试"
echo "=========================================="

# 1. 登录测试
echo -e "\n${YELLOW}=== 1. 认证模块测试 ===${NC}"
test_api "用户登录" "POST" "/api/login" "username=admin&password=123456" 0

# 2. 仪表盘统计接口测试
echo -e "\n${YELLOW}=== 2. 仪表盘模块测试 ===${NC}"
test_api "部门资产统计" "GET" "/api/dashboard/dept-stats" "" 0
test_api "资产状态统计" "GET" "/api/dashboard/status-stats" "" 0
test_api "资产类型统计" "GET" "/api/dashboard/type-stats" "" 0
test_api "资产趋势统计" "GET" "/api/dashboard/trend" "" 0

# 3. 资产管理接口测试
echo -e "\n${YELLOW}=== 3. 资产管理模块测试 ===${NC}"
test_api "资产列表查询" "GET" "/api/asset/list?page=1&limit=10" "" 0
test_api "我的资产列表" "GET" "/api/asset/my-list?page=1&limit=10" "" 0

# 4. 基础数据接口测试
echo -e "\n${YELLOW}=== 4. 基础数据模块测试 ===${NC}"
test_api "资产类型列表" "GET" "/api/base/list/type" "" 0
test_api "资产品牌列表" "GET" "/api/base/list/brand" "" 0
test_api "资产位置列表" "GET" "/api/base/list/location" "" 0
test_api "资产状态列表" "GET" "/api/base/list/status" "" 0
test_api "部门列表" "GET" "/api/base/list/department" "" 0

# 5. 用户管理接口测试
echo -e "\n${YELLOW}=== 5. 用户管理模块测试 ===${NC}"
test_api "用户列表查询" "GET" "/api/user/list?page=1&limit=10" "" 0
test_api "获取用户信息" "GET" "/api/user/profile" "" 0

# 6. 角色管理接口测试
echo -e "\n${YELLOW}=== 6. 角色管理模块测试 ===${NC}"
test_api "角色列表查询" "GET" "/api/role/list" "" 0
test_api "获取权限树" "GET" "/api/role/permissions" "" 0

# 7. 系统配置接口测试
echo -e "\n${YELLOW}=== 7. 系统配置模块测试 ===${NC}"
test_api "获取系统配置" "GET" "/api/system/config" "" 0

# 8. 日志管理接口测试
echo -e "\n${YELLOW}=== 8. 日志管理模块测试 ===${NC}"
test_api "操作日志查询" "GET" "/api/log/list?page=1&limit=10" "" 0

# 测试总结
echo -e "\n=========================================="
echo -e "  测试总结"
echo -e "=========================================="
echo -e "总测试数: $TOTAL_TESTS"
echo -e "${GREEN}通过: $PASSED_TESTS${NC}"
echo -e "${RED}失败: $FAILED_TESTS${NC}"
echo -e "通过率: $(awk "BEGIN {printf \"%.2f\", ($PASSED_TESTS/$TOTAL_TESTS)*100}")%"
echo -e "==========================================\n"

# 清理
rm -f $COOKIE_FILE

# 返回退出码
if [ $FAILED_TESTS -eq 0 ]; then
    exit 0
else
    exit 1
fi
