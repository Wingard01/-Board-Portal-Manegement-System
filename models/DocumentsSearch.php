<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use yii\db\Expression;
use app\models\Documents;
use Yii;

class DocumentsSearch extends Documents
{
    public $globalSearch; // Single search box
    public $meeting_id;   // Meeting filter
    public $status;       // Status filter
    public $category;     // Category filter
    public $uploaded_by;  // Uploader filter
    public $date_from;    // Date range filter
    public $date_to;      // Date range filter
    public $company_id;   // Company filter for superadmin
    public $board_id;     // Board filter
    public $committee_id; // Committee filter
    public $visibility;   // Visibility filter
    public $approval_status; // Approval status filter

    public function rules()
    {
        return [
            [['globalSearch', 'status', 'category', 'uploaded_by', 'meeting_id', 
              'company_id', 'board_id', 'committee_id', 'visibility', 'approval_status'], 'safe'],
            [['date_from', 'date_to'], 'date', 'format' => 'php:Y-m-d'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    /**
     * Main search method with access control
     */
    public function searchWithAccessControl($params, $user = null)
    {
        if ($user === null) {
            $user = Yii::$app->user->identity;
        }
        
        $query = Documents::find()
            ->alias('documents')
            ->joinWith([
                'meeting', 
                'agendaItem',
                'uploader',
                'company',
                'board',
                'committee'
            ]);

        // Apply access control
        $this->applyAccessControl($query, $user);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 20],
            'sort' => [
                'defaultOrder' => ['created_at' => SORT_DESC],
                'attributes' => [
                    'created_at',
                    'document_number',
                    'title',
                    'status',
                    'category',
                    'file_size',
                    'view_count',
                    'download_count',
                    'meeting_id',
                    'uploaded_by',
                    'company_id',
                ],
            ],
        ]);

        // Load search params
        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        // Apply individual filters
        $this->applyIndividualFilters($query);

        // Apply global search if filled
        if ($this->globalSearch) {
            $this->applyGlobalSearch($query);
        }

        return $dataProvider;
    }

    /**
     * Apply access control to query
     */
    protected function applyAccessControl($query, $user)
    {
        // Get accessible meetings query
        $accessibleMeetingsQuery = $this->getAccessibleMeetingsQuery($user);
        
        // Super admin sees all - no additional filtering needed
        if ($user->role !== 'superadmin') {
            // Build complex OR condition for access
            $accessCondition = ['or',
                // Company-wide documents
                [
                    'and',
                    ['documents.visibility' => Documents::VISIBILITY_COMPANY],
                    ['documents.company_id' => $user->company_id],
                    ['documents.is_published' => true]
                ],
                // Board documents where user is a member
                [
                    'and',
                    ['documents.visibility' => Documents::VISIBILITY_BOARD],
                    ['in', 'documents.board_id', 
                        \app\models\BoardMembers::find()
                            ->select('board_id')
                            ->where(['user_id' => $user->id])
                    ],
                    ['documents.is_published' => true]
                ],
                // Committee documents where user is a member
                [
                    'and',
                    ['documents.visibility' => Documents::VISIBILITY_COMMITTEE],
                    ['in', 'documents.committee_id', 
                        \app\models\CommitteeMembers::find()
                            ->select('committee_id')
                            ->where(['user_id' => $user->id])
                    ],
                    ['documents.is_published' => true]
                ],
                // Specific user access
                [
                    'and',
                    ['documents.visibility' => Documents::VISIBILITY_SPECIFIC_USERS],
                    ['in', 'documents.id', 
                        \app\models\DocumentAccess::find()
                            ->select('document_id')
                            ->where(['user_id' => $user->id])
                    ],
                    ['documents.is_published' => true]
                ],
                // User's own documents (even if not published)
                ['documents.uploaded_by' => $user->id],
                // Meeting documents where user has access to the meeting
                [
                    'and',
                    ['is not', 'documents.meeting_id', null],
                    ['in', 'documents.meeting_id', $accessibleMeetingsQuery]
                ]
            ];

            // Secretary and admin can see all documents in their company
            if (in_array($user->role, ['admin', 'secretary'])) {
                $accessCondition = ['or', $accessCondition, ['documents.company_id' => $user->company_id]];
            }
            
            // Apply the access condition to the query
            $query->andWhere($accessCondition);
        }

        // Exclude archived unless explicitly requested
        if (!Yii::$app->request->get('show_archived')) {
            $query->andWhere(['documents.is_archived' => false]);
        }
    }

    /**
     * Get query for meetings accessible to user
     */
    protected function getAccessibleMeetingsQuery($user)
    {
        $query = \app\models\Meetings::find()->select('id');
        
        if ($user->role !== 'superadmin') {
            $query->where(['company_id' => $user->company_id]);
            
            // For regular users, only meetings they are participants in
            if (!in_array($user->role, ['admin', 'secretary', 'board_chair'])) {
                $query->andWhere(['id' => 
                    (new \yii\db\Query())
                        ->select('meeting_id')
                        ->from('meeting_participants')
                        ->where(['user_id' => $user->id])
                ]);
            }
        }
        
        return $query;
    }

    /**
     * Apply individual filters
     */
    protected function applyIndividualFilters($query)
    {
        // Meeting filter
        if (!empty($this->meeting_id)) {
            $query->andFilterWhere(['documents.meeting_id' => $this->meeting_id]);
        }

        // Status filter
        if (!empty($this->status)) {
            $query->andFilterWhere(['documents.status' => $this->status]);
        }

        // Category filter
        if (!empty($this->category)) {
            $query->andFilterWhere(['documents.category' => $this->category]);
        }

        // Uploader filter
        if (!empty($this->uploaded_by)) {
            $query->andFilterWhere(['documents.uploaded_by' => $this->uploaded_by]);
        }

        // Company filter (for superadmin only)
        if (!empty($this->company_id) && Yii::$app->user->identity->role === 'superadmin') {
            $query->andFilterWhere(['documents.company_id' => $this->company_id]);
        }

        // Board filter
        if (!empty($this->board_id)) {
            $query->andFilterWhere(['documents.board_id' => $this->board_id]);
        }

        // Committee filter
        if (!empty($this->committee_id)) {
            $query->andFilterWhere(['documents.committee_id' => $this->committee_id]);
        }

        // Visibility filter
        if (!empty($this->visibility)) {
            $query->andFilterWhere(['documents.visibility' => $this->visibility]);
        }

        // Approval status filter
        if (!empty($this->approval_status)) {
            $query->andFilterWhere(['documents.approval_status' => $this->approval_status]);
        }

        // Date range filter
        if (!empty($this->date_from)) {
            $query->andFilterWhere(['>=', 'documents.created_at', $this->date_from . ' 00:00:00']);
        }
        
        if (!empty($this->date_to)) {
            $query->andFilterWhere(['<=', 'documents.created_at', $this->date_to . ' 23:59:59']);
        }

        // Filter draft documents (show all for admins, only own for regular users)
        if (!in_array(Yii::$app->user->identity->role, ['superadmin', 'admin', 'secretary'])) {
            $query->andWhere([
                'or',
                ['documents.is_published' => true],
                ['documents.uploaded_by' => Yii::$app->user->id]
            ]);
        }
    }

    /**
     * Apply global search across multiple fields - FIXED
     */
    protected function applyGlobalSearch($query)
    {
        $search = trim($this->globalSearch);
        
        // Split search term into words
        $searchTerms = preg_split('/\s+/', $search, -1, PREG_SPLIT_NO_EMPTY);
        
        foreach ($searchTerms as $term) {
            $orConditions = [
                ['ilike', 'documents.title', $term],
                ['ilike', 'documents.document_number', $term],
                ['ilike', 'documents.description', $term],
                ['ilike', 'documents.file_name', $term],
                ['ilike', 'documents.document_type', $term],
                ['ilike', 'documents.category', $term],
                ['ilike', 'documents.sub_category', $term],
                ['ilike', 'meetings.title', $term],
                ['ilike', 'agenda_items.title', $term],
                ['ilike', 'users.username', $term],
                ['ilike', 'users.email', $term],
                ['ilike', 'company.name', $term],
                ['ilike', 'boards.name', $term],
                ['ilike', 'committees.name', $term],
            ];

            // Only add status condition if there's a match
            $statusMatch = $this->matchStatus($term);
            if ($statusMatch !== null) {
                $orConditions[] = ['documents.status' => $statusMatch];
            }

            // Only add approval status condition if there's a match
            $approvalMatch = $this->matchApprovalStatus($term);
            if ($approvalMatch !== null) {
                $orConditions[] = ['documents.approval_status' => $approvalMatch];
            }

            // Only add visibility condition if there's a match
            $visibilityMatch = $this->matchVisibility($term);
            if ($visibilityMatch !== null) {
                $orConditions[] = ['documents.visibility' => $visibilityMatch];
            }

            // Only add confidentiality condition if there's a match
            $confidentialityMatch = $this->matchConfidentiality($term);
            if ($confidentialityMatch !== null) {
                $orConditions[] = ['documents.confidentiality_level' => $confidentialityMatch];
            }

            // Add date search conditions if they exist
            $dateConditions = $this->getDateSearchCondition($term);
            if (!empty($dateConditions)) {
                $orConditions[] = $dateConditions;
            }

            // Apply all OR conditions together
            $query->andFilterWhere(['or', ...$orConditions]);
        }
    }

    /**
     * Match status from search term
     */
    protected function matchStatus($term)
    {
        $statusMap = [
            'draft' => Documents::STATUS_DRAFT,
            'published' => Documents::STATUS_PUBLISHED,
            'archive' => Documents::STATUS_ARCHIVED,
            'archived' => Documents::STATUS_ARCHIVED,
            'approved' => Documents::STATUS_APPROVED,
            'review' => Documents::STATUS_UNDER_REVIEW,
            'under review' => Documents::STATUS_UNDER_REVIEW,
        ];
        
        $termLower = strtolower($term);
        return $statusMap[$termLower] ?? null;
    }

    /**
     * Match approval status from search term
     */
    protected function matchApprovalStatus($term)
    {
        $statusMap = [
            'pending' => Documents::APPROVAL_PENDING,
            'approved' => Documents::APPROVAL_APPROVED,
            'rejected' => Documents::APPROVAL_REJECTED,
            'reject' => Documents::APPROVAL_REJECTED,
        ];
        
        $termLower = strtolower($term);
        return $statusMap[$termLower] ?? null;
    }

    /**
     * Match visibility from search term
     */
    protected function matchVisibility($term)
    {
        $visibilityMap = [
            'company' => Documents::VISIBILITY_COMPANY,
            'board' => Documents::VISIBILITY_BOARD,
            'committee' => Documents::VISIBILITY_COMMITTEE,
            'specific' => Documents::VISIBILITY_SPECIFIC_USERS,
            'meeting' => Documents::VISIBILITY_MEETING,
        ];
        
        $termLower = strtolower($term);
        return $visibilityMap[$termLower] ?? null;
    }

    /**
     * Match confidentiality from search term
     */
    protected function matchConfidentiality($term)
    {
        $confidentialityMap = [
            'public' => Documents::CONFIDENTIALITY_PUBLIC,
            'confidential' => Documents::CONFIDENTIALITY_CONFIDENTIAL,
            'restricted' => Documents::CONFIDENTIALITY_RESTRICTED,
            'top secret' => Documents::CONFIDENTIALITY_TOP_SECRET,
            'secret' => Documents::CONFIDENTIALITY_TOP_SECRET,
        ];
        
        $termLower = strtolower($term);
        return $confidentialityMap[$termLower] ?? null;
    }

    /**
     * Get date search condition - FIXED
     */
    protected function getDateSearchCondition($term)
    {
        // Try to parse date in various formats
        $dateFormats = [
            'Y-m-d', 'd/m/Y', 'm/d/Y', 'd-m-Y', 'm-d-Y',
            'Y/m/d', 'd M Y', 'M d Y', 'd F Y', 'F d Y'
        ];
        
        foreach ($dateFormats as $format) {
            $date = \DateTime::createFromFormat($format, $term);
            if ($date !== false) {
                $dateString = $date->format('Y-m-d');
                return ['or',
                    ['ilike', new Expression("TO_CHAR(documents.created_at, 'YYYY-MM-DD')"), $dateString],
                    ['ilike', new Expression("TO_CHAR(documents.updated_at, 'YYYY-MM-DD')"), $dateString],
                    ['ilike', new Expression("TO_CHAR(documents.published_at, 'YYYY-MM-DD')"), $dateString],
                    ['ilike', new Expression("TO_CHAR(documents.approved_at, 'YYYY-MM-DD')"), $dateString],
                ];
            }
        }
        
        // If not a date, try numeric search for IDs and counts
        if (is_numeric($term)) {
            return ['or',
                ['documents.id' => (int)$term],
                ['documents.file_size' => (int)$term],
                ['documents.view_count' => (int)$term],
                ['documents.download_count' => (int)$term],
                ['documents.uploaded_by' => (int)$term],
                ['documents.meeting_id' => (int)$term],
                ['documents.board_id' => (int)$term],
                ['documents.committee_id' => (int)$term],
            ];
        }
        
        // Return null instead of invalid condition - FIXED
        return null;
    }

    /**
     * Get search summary for display
     */
    public function getSearchSummary()
    {
        $summary = [];
        
        if (!empty($this->globalSearch)) {
            $summary[] = "Search: \"{$this->globalSearch}\"";
        }
        
        if (!empty($this->meeting_id)) {
            $meeting = \app\models\Meetings::findOne($this->meeting_id);
            $summary[] = "Meeting: " . ($meeting ? $meeting->title : 'Unknown');
        }
        
        if (!empty($this->status)) {
            $statuses = Documents::getStatuses();
            $summary[] = "Status: " . ($statuses[$this->status] ?? $this->status);
        }
        
        if (!empty($this->category)) {
            $categories = Documents::getCategoryOptions();
            $summary[] = "Category: " . ($categories[$this->category] ?? $this->category);
        }
        
        if (!empty($this->date_from) || !empty($this->date_to)) {
            $dateRange = [];
            if (!empty($this->date_from)) {
                $dateRange[] = "From: {$this->date_from}";
            }
            if (!empty($this->date_to)) {
                $dateRange[] = "To: {$this->date_to}";
            }
            $summary[] = "Date Range: " . implode(' ', $dateRange);
        }
        
        return implode(' | ', $summary);
    }

    /**
     * Get filter options for dropdowns
     */
    public static function getFilterOptions()
    {
        $user = Yii::$app->user->identity;
        
        $options = [
            'statuses' => Documents::getStatuses(),
            'categories' => Documents::getCategoryOptions(),
            'documentTypes' => Documents::getDocumentTypeOptions(),
            'visibilities' => Documents::getVisibilityOptions(),
            'confidentialityLevels' => Documents::getConfidentialityLevels(),
            'approvalStatuses' => Documents::getApprovalStatuses(),
        ];
        
        // Add user-specific options
        $options['uploaders'] = [];
        if ($user && $user->company_id) {
            $options['uploaders'] = \yii\helpers\ArrayHelper::map(
                \app\models\Users::find()->where(['company_id' => $user->company_id])->all(),
                'id',
                'username'
            );
        }
        
        // Add meeting options
        $options['meetings'] = [];
        $meetingsQuery = \app\models\Meetings::find()->orderBy(['start_time' => SORT_DESC]);
        if ($user && $user->company_id && $user->role !== 'superadmin') {
            $meetingsQuery->where(['company_id' => $user->company_id]);
        }
        $options['meetings'] = \yii\helpers\ArrayHelper::map(
            $meetingsQuery->all(),
            'id',
            function($model) {
                return $model->title . ' (' . date('d/m/Y H:i', strtotime($model->start_time)) . ')';
            }
        );
        
        return $options;
    }

    /**
     * Original search method (for backward compatibility)
     */
    public function search($params)
    {
        // Use the new method with current user
        return $this->searchWithAccessControl($params);
    }
}