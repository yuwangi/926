Route List
+----------------------------+-------------------------+--------+-------------------------+
| Rule                       | Route                   | Method | Name                    |
+----------------------------+-------------------------+--------+-------------------------+
| api/login                  | Auth/login              | post   | Auth/login              |
| login                      | <Closure>               | get    |                         |
| logout                     | Auth/logout             | get    | Auth/logout             |
| api/dashboard/dept-stats   | Dashboard/deptStats     | get    | Dashboard/deptStats     |
| api/dashboard/status-stats | Dashboard/statusStats   | get    | Dashboard/statusStats   |
| api/dashboard/type-stats   | Dashboard/typeStats     | get    | Dashboard/typeStats     |
| api/dashboard/trend        | Dashboard/trend         | get    | Dashboard/trend         |
| api/asset/list             | Asset/list              | get    | Asset/list              |
| api/asset/save             | Asset/save              | post   | Asset/save              |
| api/asset/delete           | Asset/delete            | post   | Asset/delete            |
| api/asset/assign           | Asset/assign            | post   | Asset/assign            |
| api/asset/borrow           | Asset/borrow            | post   | Asset/borrow            |
| api/asset/return           | Asset/returnAsset       | post   | Asset/returnAsset       |
| api/asset/recover          | Asset/recover           | post   | Asset/recover           |
| api/asset/my-list          | Asset/myList            | get    | Asset/myList            |
| api/log/list               | Log/list                | get    | Log/list                |
| api/base/list/<category>   | BaseData/list           | get    | BaseData/list           |
| api/base/save/<category>   | BaseData/save           | post   | BaseData/save           |
| api/base/delete/<category> | BaseData/delete         | post   | BaseData/delete         |
| api/common/types           | Common/types            | get    | Common/types            |
| api/common/brands          | Common/brands           | get    | Common/brands           |
| api/common/locations       | Common/locations        | get    | Common/locations        |
| api/common/statuses        | Common/statuses         | get    | Common/statuses         |
| api/common/departments     | Common/departments      | get    | Common/departments      |
| api/user/list              | User/list               | get    | User/list               |
| api/user/save              | User/save               | post   | User/save               |
| api/user/delete            | User/delete             | post   | User/delete             |
| api/user/profile           | User/profile            | get    | User/profile            |
| api/user/update-profile    | User/updateProfile      | post   | User/updateProfile      |
| api/role/list              | Role/list               | get    | Role/list               |
| api/role/save              | Role/save               | post   | Role/save               |
| api/role/delete            | Role/delete             | post   | Role/delete             |
| api/role/permissions       | Role/getPermissions     | get    | Role/getPermissions     |
| api/role/role-permissions  | Role/getRolePermissions | get    | Role/getRolePermissions |
| api/role/save-perms        | Role/savePerms          | post   | Role/savePerms          |
| api/department/list        | Department/list         | get    | Department/list         |
| api/department/save        | Department/save         | post   | Department/save         |
| api/department/delete      | Department/delete       | post   | Department/delete       |
| api/system/config          | System/config           | get    | System/config           |
| api/system/save-config     | System/saveConfig       | post   | System/saveConfig       |
|                            | <Closure>               | get    |                         |
| dashboard                  | <Closure>               | get    |                         |
| asset/list                 | <Closure>               | get    |                         |
| asset/add                  | <Closure>               | get    |                         |
| asset/assign               | <Closure>               | get    |                         |
| asset/borrow               | <Closure>               | get    |                         |
| base/<category>            | BaseData/index          | get    | BaseData/index          |
| role/list                  | <Closure>               | get    |                         |
| role/perms                 | <Closure>               | get    |                         |
| user/list                  | <Closure>               | get    |                         |
| department/list            | <Closure>               | get    |                         |
| user/profile               | <Closure>               | get    |                         |
| user/my-assets             | <Closure>               | get    |                         |
| system/config              | <Closure>               | get    |                         |
| system/log                 | <Closure>               | get    |                         |
+----------------------------+-------------------------+--------+-------------------------+
